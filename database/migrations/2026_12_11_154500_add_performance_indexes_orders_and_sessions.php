<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Add missing performance indexes on vendor tenant tables:
 * - tbl_order_items (idx_order_id) — fixes full-table locks on POS Edit & order joins
 * - tbl_order_details (idx_order_unique_id, idx_order_status_date, idx_payment_status, idx_user_id, idx_source)
 * - ci_sessions (PRIMARY KEY on id, KEY on timestamp) — fixes full-table scans on storefront sessions
 */
class Migration_2026_12_11_154500_add_performance_indexes_orders_and_sessions
{
	public $name = '2026_12_11_154500_add_performance_indexes_orders_and_sessions';

	/**
	 * @param mysqli $mysqli
	 * @param Schema_migrator $migrator
	 * @return array
	 */
	public function up($mysqli, $migrator)
	{
		$messages = array();

		// 1. tbl_order_items: index on order_id (prevents full-table scan & InnoDB table lock on POS Edit DELETE)
		if ($migrator->table_exists($mysqli, 'tbl_order_items') && $migrator->column_exists($mysqli, 'tbl_order_items', 'order_id')) {
			if (!$migrator->index_exists($mysqli, 'tbl_order_items', 'idx_order_id')) {
				$messages[] = $migrator->add_index_if_missing($mysqli, 'tbl_order_items', 'idx_order_id', '(`order_id`)');
			}
		}

		// 2. tbl_order_details: indexes for POS Edit/Pending lookups, Orders list, and date filters
		if ($migrator->table_exists($mysqli, 'tbl_order_details')) {
			$order_indexes = array(
				'idx_order_unique_id' => array('cols' => array('order_unique_id'), 'def' => '(`order_unique_id`)'),
				'idx_order_status_date' => array('cols' => array('order_status', 'order_date'), 'def' => '(`order_status`,`order_date`)'),
				'idx_payment_status' => array('cols' => array('payment_status'), 'def' => '(`payment_status`)'),
				'idx_user_id' => array('cols' => array('user_id'), 'def' => '(`user_id`)'),
				'idx_source' => array('cols' => array('source'), 'def' => '(`source`)'),
			);
			foreach ($order_indexes as $idx_name => $spec) {
				if ($migrator->index_exists($mysqli, 'tbl_order_details', $idx_name)) {
					continue;
				}
				$all_cols_exist = TRUE;
				foreach ($spec['cols'] as $col) {
					if (!$migrator->column_exists($mysqli, 'tbl_order_details', $col)) {
						$all_cols_exist = FALSE;
						break;
					}
				}
				if ($all_cols_exist) {
					$messages[] = $migrator->add_index_if_missing($mysqli, 'tbl_order_details', $idx_name, $spec['def']);
				}
			}
		}

		// 3. ci_sessions: add PRIMARY KEY (id) and timestamp index (truncate stale rows first if PK missing)
		if ($migrator->table_exists($mysqli, 'ci_sessions')) {
			if ($migrator->column_exists($mysqli, 'ci_sessions', 'id') && !$migrator->index_exists($mysqli, 'ci_sessions', 'PRIMARY')) {
				if (!$mysqli->query("TRUNCATE TABLE `ci_sessions`")) {
					throw new RuntimeException('TRUNCATE ci_sessions failed: ' . $mysqli->error);
				}
				if (!$mysqli->query("ALTER TABLE `ci_sessions` ADD PRIMARY KEY (`id`)")) {
					throw new RuntimeException('ADD PRIMARY KEY on ci_sessions failed: ' . $mysqli->error);
				}
				$messages[] = 'Truncated ci_sessions and added PRIMARY KEY (id)';
			}
			if ($migrator->column_exists($mysqli, 'ci_sessions', 'timestamp') && !$migrator->index_exists($mysqli, 'ci_sessions', 'ci_sessions_timestamp')) {
				$messages[] = $migrator->add_index_if_missing($mysqli, 'ci_sessions', 'ci_sessions_timestamp', '(`timestamp`)');
			}
		}

		return array(
			'status' => 'done',
			'message' => !empty($messages) ? implode('; ', $messages) : 'Performance indexes already exist (or vendor tables not present)',
		);
	}
}
