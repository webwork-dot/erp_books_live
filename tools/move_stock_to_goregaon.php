<?php
/**
 * Move all Main Admin stock into Goregaon Warehouse.
 * Usage: C:\xampp\php\php.exe tools/move_stock_to_goregaon.php
 */
$mysqli = new mysqli('127.0.0.1', 'root', '', 'erp_client_kirtibookin');
if ($mysqli->connect_error) {
	fwrite(STDERR, 'DB connect failed: ' . $mysqli->connect_error . PHP_EOL);
	exit(1);
}
$mysqli->set_charset('utf8mb4');

$from = 1; // Main Admin Stock
$to = 2;   // Goregaon Warehouse
$actor = 43;
$run = time();

$wh = $mysqli->query("SELECT id,name FROM inventory_locations WHERE id={$to}")->fetch_assoc();
if (empty($wh)) {
	fwrite(STDERR, "Goregaon location id {$to} not found\n");
	exit(1);
}

$mysqli->begin_transaction();

$res = $mysqli->query(
	"SELECT item_type, item_ref_id, variation_key, school_id, branch_id, qty_available
	 FROM inventory_stock_snapshot
	 WHERE location_id = {$from}"
);
if (!$res) {
	fwrite(STDERR, $mysqli->error . PHP_EOL);
	exit(1);
}

$moved = 0;
$qtyTotal = 0.0;

while ($row = $res->fetch_assoc()) {
	$qty = (float)$row['qty_available'];
	if ($qty <= 0) {
		continue;
	}

	$itemType = (string)$row['item_type'];
	$itemRef = (int)$row['item_ref_id'];
	$vk = ($row['variation_key'] !== null && $row['variation_key'] !== '') ? (string)$row['variation_key'] : 'default';
	$sid = (int)$row['school_id'];
	$bid = (int)$row['branch_id'];

	$destQ = $mysqli->query(
		"SELECT id, qty_available FROM inventory_stock_snapshot
		 WHERE location_id={$to}
		   AND item_type='" . $mysqli->real_escape_string($itemType) . "'
		   AND item_ref_id={$itemRef}
		   AND variation_key='" . $mysqli->real_escape_string($vk) . "'
		   AND school_id={$sid}
		   AND branch_id={$bid}
		 LIMIT 1"
	);
	$dest = $destQ ? $destQ->fetch_assoc() : null;
	$toBefore = $dest ? (float)$dest['qty_available'] : 0.0;
	$toAfter = $toBefore + $qty;

	if ($dest) {
		$mysqli->query('UPDATE inventory_stock_snapshot SET qty_available=' . $toAfter . ' WHERE id=' . (int)$dest['id']);
	} else {
		$mysqli->query(
			"INSERT INTO inventory_stock_snapshot
			 (location_id, item_type, item_ref_id, variation_key, school_id, branch_id, qty_available)
			 VALUES (
			   {$to},
			   '" . $mysqli->real_escape_string($itemType) . "',
			   {$itemRef},
			   '" . $mysqli->real_escape_string($vk) . "',
			   {$sid},
			   {$bid},
			   {$toAfter}
			 )"
		);
	}

	$mysqli->query(
		"UPDATE inventory_stock_snapshot SET qty_available=0
		 WHERE location_id={$from}
		   AND item_type='" . $mysqli->real_escape_string($itemType) . "'
		   AND item_ref_id={$itemRef}
		   AND variation_key='" . $mysqli->real_escape_string($vk) . "'
		   AND school_id={$sid}
		   AND branch_id={$bid}"
	);

	$refBase = substr('WHTR:SEED:' . $run . ':' . $itemType . ':' . $itemRef . ':' . str_replace('.', '', (string)microtime(true)), 0, 110);
	$outRef = $mysqli->real_escape_string($refBase . ':OUT');
	$inRef = $mysqli->real_escape_string($refBase . ':IN');
	$outRem = $mysqli->real_escape_string('Bulk move all stock to Goregaon Warehouse');
	$inRem = $mysqli->real_escape_string('Bulk receive all stock from Main Admin Stock');
	$neg = -1 * $qty;

	$mysqli->query(
		"INSERT INTO inventory_stock_movements
		 (movement_type, external_ref, location_id, item_type, item_ref_id, variation_key, school_id, branch_id, qty_delta, qty_before, qty_after, actor_type, actor_id, remarks)
		 VALUES
		 ('warehouse_transfer_out', '{$outRef}', {$from}, '" . $mysqli->real_escape_string($itemType) . "', {$itemRef}, '" . $mysqli->real_escape_string($vk) . "', {$sid}, {$bid}, {$neg}, {$qty}, 0, 'vendor_admin', {$actor}, '{$outRem}'),
		 ('warehouse_transfer_in', '{$inRef}', {$to}, '" . $mysqli->real_escape_string($itemType) . "', {$itemRef}, '" . $mysqli->real_escape_string($vk) . "', {$sid}, {$bid}, {$qty}, {$toBefore}, {$toAfter}, 'vendor_admin', {$actor}, '{$inRem}')"
	);

	$moved++;
	$qtyTotal += $qty;
}

if (!$mysqli->commit()) {
	$mysqli->rollback();
	fwrite(STDERR, 'Commit failed: ' . $mysqli->error . PHP_EOL);
	exit(1);
}

$check = $mysqli->query(
	"SELECT location_id, COUNT(*) c, SUM(qty_available) q
	 FROM inventory_stock_snapshot
	 GROUP BY location_id"
);
echo "Moved {$moved} SKUs, total qty {$qtyTotal} -> {$wh['name']}\n";
echo "Snapshot totals by location:\n";
while ($c = $check->fetch_assoc()) {
	echo "  location {$c['location_id']}: rows={$c['c']} qty={$c['q']}\n";
}
$mysqli->close();
