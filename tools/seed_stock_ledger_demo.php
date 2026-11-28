<?php
/**
 * One-off demo seed: opening + purchase IN + sale OUT for every active product.
 * Usage: C:\xampp\php\php.exe tools\seed_stock_ledger_demo.php
 */
$mysqli = new mysqli('127.0.0.1', 'root', '', 'erp_client_kirtibookin');
if ($mysqli->connect_error) {
	fwrite(STDERR, 'DB connect failed: ' . $mysqli->connect_error . PHP_EOL);
	exit(1);
}
$mysqli->set_charset('utf8mb4');

$locationId = 1;
$actorId = 43;
$runId = time();
$itemType = 'book';
$variationKey = 'default';
$actorType = 'vendor_admin';

echo "Clearing existing inventory movements/snapshots...\n";
$mysqli->query('DELETE FROM inventory_stock_movements');
$mysqli->query('DELETE FROM inventory_stock_snapshot');

$products = $mysqli->query("SELECT id FROM erp_products WHERE COALESCE(is_deleted, 0) = 0 ORDER BY id ASC");
if (!$products) {
	fwrite(STDERR, 'Product query failed: ' . $mysqli->error . PHP_EOL);
	exit(1);
}

$moveSql = $mysqli->prepare(
	'INSERT INTO inventory_stock_movements
	(movement_type, external_ref, order_id, order_item_id, location_id, item_type, item_ref_id, variation_key, school_id, branch_id, qty_delta, qty_before, qty_after, actor_type, actor_id, remarks, meta_json, created_at)
	VALUES (?, ?, NULL, NULL, ?, ?, ?, ?, 0, 0, ?, ?, ?, ?, ?, ?, NULL, ?)'
);
if (!$moveSql) {
	fwrite(STDERR, 'Prepare failed: ' . $mysqli->error . PHP_EOL);
	exit(1);
}

$count = 0;
while ($row = $products->fetch_assoc()) {
	$pid = (int)$row['id'];
	$opening = 20 + ($pid % 50);   // 20..69
	$purchase = 10 + ($pid % 20);  // 10..29
	$sale1 = 5 + ($pid % 10);      // 5..14
	$sale2 = 2 + ($pid % 5);       // 2..6
	$qty = 0.0;

	$steps = array(
		array(
			'type' => 'opening_stock',
			'delta' => (float)$opening,
			'ref' => "seed_opening:{$pid}:{$runId}",
			'remarks' => 'Demo opening stock',
			'created' => '2026-11-01 10:00:00',
		),
		array(
			'type' => 'purchase_receipt',
			'delta' => (float)$purchase,
			'ref' => sprintf('PR:PR-%04d/26-27:%d:%d.1', ($pid % 9000) + 1, $pid, $runId),
			'remarks' => 'Demo purchase receipt',
			'created' => '2026-11-08 11:30:00',
		),
		array(
			'type' => 'pos_sale_out',
			'delta' => -1.0 * (float)min($sale1, (int)($qty + $opening + $purchase)),
			'ref' => "pos_sale_out:DEMO-{$pid}-A:{$runId}",
			'remarks' => 'Demo POS sale',
			'created' => '2026-11-15 14:15:00',
		),
		array(
			'type' => 'order_sale_out',
			'delta' => -1.0 * (float)$sale2,
			'ref' => "order_sale_out:ORD-DEMO-{$pid}:{$runId}",
			'remarks' => 'Demo order sale',
			'created' => '2026-11-22 16:45:00',
		),
	);

	// Recalculate sale deltas with running qty so stock never goes negative
	$qty = 0.0;
	foreach ($steps as $i => $step) {
		if ($step['type'] === 'pos_sale_out') {
			$steps[$i]['delta'] = -1.0 * (float)min($sale1, (int)$qty);
		} elseif ($step['type'] === 'order_sale_out') {
			$steps[$i]['delta'] = -1.0 * (float)min($sale2, (int)$qty);
		}

		$before = $qty;
		$delta = (float)$steps[$i]['delta'];
		$after = $before + $delta;
		$type = $steps[$i]['type'];
		$ref = $steps[$i]['ref'];
		$remarks = $steps[$i]['remarks'];
		$created = $steps[$i]['created'];

		// types: s s i s i s d d d s i s s
		$moveSql->bind_param(
			'ssisisdddsiss',
			$type,
			$ref,
			$locationId,
			$itemType,
			$pid,
			$variationKey,
			$delta,
			$before,
			$after,
			$actorType,
			$actorId,
			$remarks,
			$created
		);
		if (!$moveSql->execute()) {
			fwrite(STDERR, "Move fail {$type} product {$pid}: {$moveSql->error}\n");
			exit(1);
		}
		$qty = $after;
	}

	$count++;
	if ($count % 100 === 0) {
		echo "Seeded {$count} products...\n";
	}
}

if (!$mysqli->query(
	'INSERT INTO inventory_stock_snapshot
	(location_id, item_type, item_ref_id, variation_key, school_id, branch_id, qty_available, created_at, updated_at)
	SELECT m.location_id, m.item_type, m.item_ref_id, m.variation_key, 0, 0, m.qty_after, m.created_at, m.created_at
	FROM inventory_stock_movements m
	INNER JOIN (
		SELECT item_type, item_ref_id, IFNULL(variation_key, \'\') AS vk, location_id, MAX(id) AS max_id
		FROM inventory_stock_movements
		GROUP BY item_type, item_ref_id, IFNULL(variation_key, \'\'), location_id
	) t ON m.id = t.max_id'
)) {
	fwrite(STDERR, 'Snapshot rebuild failed: ' . $mysqli->error . PHP_EOL);
	exit(1);
}

$moves = (int)$mysqli->query('SELECT COUNT(*) c FROM inventory_stock_movements')->fetch_assoc()['c'];
$snaps = (int)$mysqli->query('SELECT COUNT(*) c FROM inventory_stock_snapshot')->fetch_assoc()['c'];
$sample = $mysqli->query(
	"SELECT item_ref_id,
		SUM(CASE WHEN qty_delta > 0 AND movement_type <> 'opening_stock' THEN qty_delta ELSE 0 END) AS period_in,
		SUM(CASE WHEN qty_delta < 0 THEN ABS(qty_delta) ELSE 0 END) AS period_out,
		(SELECT qty_after FROM inventory_stock_movements m2 WHERE m2.item_ref_id = m.item_ref_id AND m2.movement_type='opening_stock' LIMIT 1) AS opening,
		(SELECT qty_available FROM inventory_stock_snapshot s WHERE s.item_ref_id = m.item_ref_id LIMIT 1) AS closing
	 FROM inventory_stock_movements m
	 WHERE item_ref_id IN (1,5,10,100)
	 GROUP BY item_ref_id
	 ORDER BY item_ref_id"
);

echo "Done. Products: {$count}, movements: {$moves}, snapshots: {$snaps}\n";
echo "Sample (product | opening | IN | OUT | closing):\n";
while ($s = $sample->fetch_assoc()) {
	echo sprintf(
		"  #%d | %s | %s | %s | %s\n",
		$s['item_ref_id'],
		$s['opening'],
		$s['period_in'],
		$s['period_out'],
		$s['closing']
	);
}

$mysqli->close();
