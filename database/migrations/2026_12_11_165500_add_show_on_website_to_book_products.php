<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Add show_on_website flag (default 1 = visible on website) to textbook,
 * notebook, stationery, and unified erp_products tables so bulk-imported
 * "System Only" products can be hidden from the storefront while all
 * existing products remain visible by default.
 */
class Migration_2026_12_11_165500_add_show_on_website_to_book_products
{
	public $name = '2026_12_11_165500_add_show_on_website_to_book_products';

	/**
	 * @param mysqli $mysqli
	 * @param Schema_migrator $migrator
	 * @return array
	 */
	public function up($mysqli, $migrator)
	{
		$messages = array();
		$tables = array('erp_textbooks', 'erp_notebooks', 'erp_stationery', 'erp_products');

		foreach ($tables as $tbl) {
			if (!$migrator->table_exists($mysqli, $tbl)) {
				continue;
			}
			if (!$migrator->column_exists($mysqli, $tbl, 'show_on_website')) {
				$messages[] = $migrator->add_column_if_missing(
					$mysqli,
					$tbl,
					'show_on_website',
					"TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Visible on website, 0=System/POS only'"
				);
			}
		}

		return array(
			'status' => 'done',
			'message' => !empty($messages) ? implode('; ', $messages) : 'show_on_website columns already exist',
		);
	}
}
