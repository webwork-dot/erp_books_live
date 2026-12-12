<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

/**
 * Stock import Excel template + parse.
 * Template lists all vendor products with system_count + physical_count.
 * Empty physical_count = leave stock unchanged.
 */
class Stock_import_model extends CI_Model
{
	const HEADERS = array(
		'product_name',
		'type',
		'publisher',
		'board',
		'grade_age_type',
		'grade',
		'age',
		'category',
		'brand',
		'colour',
		'size',
		'school',
		'item_type',
		'item_ref_id',
		'variation_key',
		'school_id',
		'branch_id',
		'system_count',
		'physical_count'
	);

	public function __construct()
	{
		parent::__construct();
	}

	protected function bootstrapSpreadsheet()
	{
		static $bootstrapped = FALSE;
		if ($bootstrapped) {
			return;
		}
		$autoload = APPPATH . 'vendor/autoload.php';
		if (!file_exists($autoload)) {
			throw new RuntimeException('Composer autoload not found. Run composer install in application/.');
		}
		require_once $autoload;
		$bootstrapped = TRUE;
	}

	/**
	 * @param	int		$vendor_id
	 * @param	array	$features	has_textbook, has_notebook, has_stationery
	 * @param	array	$catalog_rows	from buildStockCatalogRows()
	 * @return	Spreadsheet
	 */
	public function buildTemplate($vendor_id, array $features, array $catalog_rows = array())
	{
		$this->bootstrapSpreadsheet();
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Stock');

		$this->writeHeaderRow($sheet, self::HEADERS);

		$dataRows = array();
		foreach ($catalog_rows as $row) {
			$ptype = strtolower((string)(isset($row['product_type']) ? $row['product_type'] : ''));
			$type_label = !empty($row['uniform_type_name']) ? (string)$row['uniform_type_name'] : ucfirst($ptype);
			$grade_age = strtolower((string)(isset($row['grade_age_type']) ? $row['grade_age_type'] : ''));
			$grade_name = (string)(isset($row['grade_name']) ? $row['grade_name'] : '');
			if ($grade_name === '-') {
				$grade_name = '';
			}
			$grade_val = ($grade_age === 'grade') ? $grade_name : '';
			$age_val = ($grade_age === 'age') ? $grade_name : '';
			$size_val = '';
			if (strtolower((string)$row['item_type']) === 'uniform') {
				$vk = (string)(isset($row['variation_key']) ? $row['variation_key'] : '');
				$size_val = ($vk !== '' && strtolower($vk) !== 'default') ? $vk : '';
			}
			$school_name = (string)(isset($row['school_name']) ? $row['school_name'] : '');
			if ($school_name === '-') {
				$school_name = '';
			}

			$system_qty = (int)round(isset($row['qty_available']) ? (float)$row['qty_available'] : 0);
			if ($system_qty < 0) {
				$system_qty = 0;
			}
			$dataRows[] = array(
				(string)$row['product_name'],
				$type_label,
				(string)(isset($row['publisher_name']) ? $row['publisher_name'] : ''),
				(isset($row['board_name']) && $row['board_name'] !== '-' ? (string)$row['board_name'] : ''),
				$grade_age !== '' ? ucfirst($grade_age) : '',
				$grade_val,
				$age_val,
				(string)(isset($row['category_name']) ? $row['category_name'] : ''),
				(string)(isset($row['brand_name']) ? $row['brand_name'] : ''),
				(string)(isset($row['colour_name']) ? $row['colour_name'] : ''),
				$size_val,
				$school_name,
				(string)$row['item_type'],
				(int)$row['item_ref_id'],
				!empty($row['variation_key']) ? (string)$row['variation_key'] : 'default',
				isset($row['school_id']) ? (int)$row['school_id'] : 0,
				isset($row['branch_id']) ? (int)$row['branch_id'] : 0,
				$system_qty,
				'' // physical_count blank — fill only rows to update
			);
		}

		if (!empty($dataRows)) {
			// strictNullComparison=true so 0 stock is written as 0 (not blank; 0 == null in PHP)
			$sheet->fromArray($dataRows, NULL, 'A2', TRUE);
		}

		$headerCount = count(self::HEADERS);
		$lastCol = Coordinate::stringFromColumnIndex($headerCount);
		$lastDataRow = max(2, count($dataRows) + 1);

		// system_count column (read-only hint)
		$cols = $this->headerColumnMap(self::HEADERS);
		$systemCol = $cols['system_count'];
		$physicalCol = $cols['physical_count'];
		$sheet->getStyle($systemCol . '2:' . $systemCol . $lastDataRow)->getFill()
			->setFillType(Fill::FILL_SOLID)
			->getStartColor()->setRGB('F1F5F9');
		$sheet->getStyle($physicalCol . '2:' . $physicalCol . $lastDataRow)->getFill()
			->setFillType(Fill::FILL_SOLID)
			->getStartColor()->setRGB('FEF9C3');
		$sheet->getStyle($systemCol . '2:' . $physicalCol . $lastDataRow)
			->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);

		// Instructions sheet
		$info = $spreadsheet->createSheet();
		$info->setTitle('Instructions');
		$info->setCellValue('A1', 'How to use');
		$info->getStyle('A1')->getFont()->setBold(TRUE);
		$info->setCellValue('A3', '1. Stock sheet lists all active products for this vendor.');
		$info->setCellValue('A4', '2. system_count = current stock at the selected warehouse (do not change).');
		$info->setCellValue('A5', '3. Enter physical_count only for products you counted at that warehouse.');
		$info->setCellValue('A6', '4. Leave physical_count empty to keep that warehouse stock unchanged.');
		$info->setCellValue('A7', '5. Example: warehouse 11, physical 18 → that warehouse becomes 18. Other warehouses are not changed.');
		$info->setCellValue('A8', '6. physical_count 0 is valid and will set that warehouse stock to 0.');
		$info->setCellValue('A9', '7. Do not change item_type / item_ref_id / variation_key / school_id / branch_id.');
		$info->getColumnDimension('A')->setWidth(90);

		foreach (range(1, $headerCount) as $i) {
			$sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i))->setAutoSize(TRUE);
		}

		// Hide technical id columns (still present for matching)
		foreach (array('item_type', 'item_ref_id', 'variation_key', 'school_id', 'branch_id') as $hiddenKey) {
			if (isset($cols[$hiddenKey])) {
				$sheet->getColumnDimension($cols[$hiddenKey])->setVisible(FALSE);
			}
		}

		$spreadsheet->setActiveSheetIndex(0);
		return $spreadsheet;
	}

	public function streamSpreadsheet(Spreadsheet $spreadsheet, $download_name)
	{
		$this->bootstrapSpreadsheet();
		while (ob_get_level() > 0) {
			ob_end_clean();
		}
		if (function_exists('ini_set')) {
			@ini_set('zlib.output_compression', 'Off');
		}
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . $download_name . '"');
		header('Cache-Control: max-age=0, no-cache, no-store, must-revalidate');
		header('Pragma: public');
		header('Expires: 0');
		$writer = new Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}

	/**
	 * Parse uploaded xlsx into normalized rows.
	 *
	 * @return	array
	 */
	public function parseUpload($tmp_path)
	{
		$this->bootstrapSpreadsheet();
		$spreadsheet = IOFactory::load($tmp_path);
		$sheet = $spreadsheet->getSheetByName('Stock');
		if (!$sheet) {
			$sheet = $spreadsheet->getSheet(0);
		}
		$highestRow = (int)$sheet->getHighestDataRow();
		$highestCol = $sheet->getHighestDataColumn();
		if ($highestRow < 2) {
			throw new RuntimeException('The file has no data rows.');
		}

		$headerRow = $sheet->rangeToArray('A1:' . $highestCol . '1', NULL, TRUE, FALSE)[0];
		$headerMap = $this->buildHeaderMap($headerRow);
		if (!isset($headerMap['physical_count']) && !isset($headerMap['qty'])) {
			throw new RuntimeException('Template must include a physical_count column (or legacy qty). Download a fresh template.');
		}
		if (!isset($headerMap['physical_count']) && isset($headerMap['qty'])) {
			$headerMap['physical_count'] = $headerMap['qty'];
		}

		$rows = array();
		for ($r = 2; $r <= $highestRow; $r++) {
			$lineValues = $sheet->rangeToArray('A' . $r . ':' . $highestCol . $r, NULL, TRUE, FALSE)[0];
			$data = array();
			$hasValue = FALSE;
			foreach ($headerMap as $key => $colIndex) {
				$raw = isset($lineValues[$colIndex]) ? $lineValues[$colIndex] : NULL;
				if ($raw === NULL) {
					$value = '';
				} else {
					$value = trim((string)$raw);
				}
				$data[$key] = $value;
				if ($value !== '') {
					$hasValue = TRUE;
				}
			}
			if (!$hasValue) {
				continue;
			}
			$data['_line'] = $r;
			$rows[] = $data;
		}
		return $rows;
	}

	/**
	 * Dry-run preview of a stock import file against warehouse catalog + current qty.
	 *
	 * @param	string	$tmp_path
	 * @param	array	$catalog_rows
	 * @param	callable	$qtyResolver	function($matchedRow): array{before_qty:float,has_history:bool}
	 * @param	string	$warehouse_name
	 * @return	array
	 */
	public function previewImport($tmp_path, array $catalog_rows, $qtyResolver, $warehouse_name = '')
	{
		$import_rows = $this->parseUpload($tmp_path);
		$preview = array(
			'total' => 0,
			'to_opening' => 0,
			'to_update' => 0,
			'to_skip' => 0,
			'errors' => 0,
			'warehouse_name' => (string) $warehouse_name,
			'rows' => array(),
		);

		foreach ($import_rows as $import_row) {
			$line = isset($import_row['_line']) ? (int) $import_row['_line'] : 0;
			$preview['total']++;
			$product_name = trim((string) (isset($import_row['product_name']) ? $import_row['product_name'] : ''));
			$type_label = trim((string) (isset($import_row['type']) ? $import_row['type'] : ''));
			$system_from_file = isset($import_row['system_count']) ? trim((string) $import_row['system_count']) : '';
			$qty_raw = isset($import_row['physical_count']) ? trim((string) $import_row['physical_count']) : '';
			if ($qty_raw === '' && isset($import_row['qty'])) {
				$qty_raw = trim((string) $import_row['qty']);
			}

			$entry = array(
				'line' => $line,
				'product_name' => $product_name,
				'type' => $type_label,
				'system_count' => $system_from_file,
				'physical_count' => $qty_raw,
				'before_qty' => null,
				'after_qty' => null,
				'action' => 'skip',
				'error' => '',
				'matched' => null,
				'item_type' => '',
				'item_ref_id' => 0,
				'variation_key' => 'default',
				'school_id' => 0,
				'branch_id' => 0,
			);

			if ($qty_raw === '') {
				$entry['action'] = 'skip';
				$entry['error'] = 'Empty physical_count — no change';
				$preview['to_skip']++;
				$preview['rows'][] = $entry;
				continue;
			}
			if (!is_numeric($qty_raw) || (float) $qty_raw < 0) {
				$entry['action'] = 'error';
				$entry['error'] = 'Invalid physical_count';
				$preview['errors']++;
				$preview['rows'][] = $entry;
				continue;
			}

			$match_error = '';
			$matched = $this->matchCatalogRow($import_row, $catalog_rows, $match_error);
			if (!$matched) {
				$entry['action'] = 'error';
				$entry['error'] = $match_error !== '' ? $match_error : 'No matching product';
				$preview['errors']++;
				$preview['rows'][] = $entry;
				continue;
			}

			$entry['matched'] = $matched;
			$entry['item_type'] = (string) $matched['item_type'];
			$entry['item_ref_id'] = (int) $matched['item_ref_id'];
			$entry['variation_key'] = !empty($matched['variation_key']) ? (string) $matched['variation_key'] : 'default';
			$entry['school_id'] = isset($matched['school_id']) ? (int) $matched['school_id'] : 0;
			$entry['branch_id'] = isset($matched['branch_id']) ? (int) $matched['branch_id'] : 0;
			if ($entry['product_name'] === '' && !empty($matched['product_name'])) {
				$entry['product_name'] = (string) $matched['product_name'];
			}
			if ($entry['type'] === '' && !empty($matched['product_type'])) {
				$entry['type'] = ucfirst((string) $matched['product_type']);
			}

			$qtyInfo = is_callable($qtyResolver) ? call_user_func($qtyResolver, $matched) : array('before_qty' => 0.0, 'has_history' => FALSE);
			$before_qty = isset($qtyInfo['before_qty']) ? (float) $qtyInfo['before_qty'] : 0.0;
			$has_history = !empty($qtyInfo['has_history']);
			$after_qty = (float) $qty_raw;
			$entry['before_qty'] = $before_qty;
			$entry['after_qty'] = $after_qty;
			$entry['system_count'] = (string) (int) round($before_qty);

			if (!$has_history && $before_qty <= 0) {
				$entry['action'] = 'opening';
				$preview['to_opening']++;
			} elseif (abs($after_qty - $before_qty) < 0.00001) {
				$entry['action'] = 'skip';
				$entry['error'] = 'No qty change';
				$preview['to_skip']++;
			} else {
				$entry['action'] = 'update';
				$preview['to_update']++;
			}
			$preview['rows'][] = $entry;
		}

		return $preview;
	}

	/**
	 * Match one import row against catalog rows from buildStockCatalogRows().
	 *
	 * @return	array|null	Single matched catalog row, or null if none / ambiguous (sets $error)
	 */
	public function matchCatalogRow(array $importRow, array $catalogRows, &$error)
	{
		$error = '';

		// Prefer exact key match from template IDs
		$item_type = strtolower(trim((string)(isset($importRow['item_type']) ? $importRow['item_type'] : '')));
		$item_ref_id = (int)(isset($importRow['item_ref_id']) ? $importRow['item_ref_id'] : 0);
		if ($item_type !== '' && $item_ref_id > 0) {
			$variation_key = trim((string)(isset($importRow['variation_key']) ? $importRow['variation_key'] : ''));
			if ($variation_key === '') {
				$variation_key = 'default';
			}
			$school_id = (int)(isset($importRow['school_id']) ? $importRow['school_id'] : 0);
			$branch_id = (int)(isset($importRow['branch_id']) ? $importRow['branch_id'] : 0);
			foreach ($catalogRows as $row) {
				if (strtolower((string)$row['item_type']) !== $item_type) {
					continue;
				}
				if ((int)$row['item_ref_id'] !== $item_ref_id) {
					continue;
				}
				$row_vk = !empty($row['variation_key']) ? (string)$row['variation_key'] : 'default';
				if (strcasecmp($row_vk, $variation_key) !== 0) {
					continue;
				}
				if ((int)(isset($row['school_id']) ? $row['school_id'] : 0) !== $school_id) {
					continue;
				}
				if ((int)(isset($row['branch_id']) ? $row['branch_id'] : 0) !== $branch_id) {
					continue;
				}
				return $row;
			}
			$error = 'No product matched item_ref_id ' . $item_ref_id . ' (' . $item_type . '). Re-download the template.';
			return NULL;
		}

		$product_name = strtolower(trim((string)(isset($importRow['product_name']) ? $importRow['product_name'] : '')));
		$type = $this->normalizeType(isset($importRow['type']) ? $importRow['type'] : '');
		if ($product_name === '' || $type === '') {
			$error = 'Product name and type are required (or include item_type + item_ref_id).';
			return NULL;
		}

		$publisher = strtolower(trim((string)(isset($importRow['publisher']) ? $importRow['publisher'] : '')));
		$board = strtolower(trim((string)(isset($importRow['board']) ? $importRow['board'] : '')));
		$grade_age_type = $this->normalizeGradeAgeType(isset($importRow['grade_age_type']) ? $importRow['grade_age_type'] : '');
		$grade = strtolower(trim((string)(isset($importRow['grade']) ? $importRow['grade'] : '')));
		$age = strtolower(trim((string)(isset($importRow['age']) ? $importRow['age'] : '')));
		$category = strtolower(trim((string)(isset($importRow['category']) ? $importRow['category'] : '')));
		$brand = strtolower(trim((string)(isset($importRow['brand']) ? $importRow['brand'] : '')));
		$colour = strtolower(trim((string)(isset($importRow['colour']) ? $importRow['colour'] : '')));
		$size = strtolower(trim((string)(isset($importRow['size']) ? $importRow['size'] : '')));

		$matches = array();
		foreach ($catalogRows as $row) {
			$row_type = strtolower(trim((string)(isset($row['product_type']) ? $row['product_type'] : '')));
			$row_name = strtolower(trim((string)(isset($row['product_name']) ? $row['product_name'] : '')));
			if ($row_name !== $product_name) {
				continue;
			}
			if ($row_type !== $type) {
				$ut = strtolower(trim((string)(isset($row['uniform_type_name']) ? $row['uniform_type_name'] : '')));
				if ($ut !== $type) {
					continue;
				}
			}
			if ($publisher !== '' && strtolower(trim((string)(isset($row['publisher_name']) ? $row['publisher_name'] : ''))) !== $publisher) {
				continue;
			}
			if ($board !== '' && strtolower(trim((string)(isset($row['board_name']) ? $row['board_name'] : ''))) !== $board) {
				continue;
			}
			if ($grade_age_type !== '' && strtolower(trim((string)(isset($row['grade_age_type']) ? $row['grade_age_type'] : ''))) !== $grade_age_type) {
				continue;
			}
			if ($grade !== '') {
				$grade_name = strtolower((string)(isset($row['grade_name']) ? $row['grade_name'] : ''));
				if ($grade_name === '-' || $grade_name === '') {
					continue;
				}
				$parts = array_map('trim', explode(',', $grade_name));
				if (!in_array($grade, $parts, TRUE)) {
					continue;
				}
			}
			if ($age !== '') {
				$grade_name = strtolower((string)(isset($row['grade_name']) ? $row['grade_name'] : ''));
				$parts = array_map('trim', explode(',', $grade_name));
				if (!in_array($age, $parts, TRUE)) {
					continue;
				}
			}
			if ($category !== '' && strtolower(trim((string)(isset($row['category_name']) ? $row['category_name'] : ''))) !== $category) {
				continue;
			}
			if ($brand !== '' && strtolower(trim((string)(isset($row['brand_name']) ? $row['brand_name'] : ''))) !== $brand) {
				continue;
			}
			if ($colour !== '' && strtolower(trim((string)(isset($row['colour_name']) ? $row['colour_name'] : ''))) !== $colour) {
				continue;
			}
			if ($size !== '') {
				$vk = strtolower(trim((string)(isset($row['variation_key']) ? $row['variation_key'] : '')));
				if ($vk !== $size) {
					continue;
				}
			}
			$matches[] = $row;
		}

		if (count($matches) === 0) {
			$error = 'No product matched "' . (isset($importRow['product_name']) ? $importRow['product_name'] : '') . '" (' . $type . '). Check name/filters.';
			return NULL;
		}
		if (count($matches) > 1) {
			$error = 'Multiple products matched "' . (isset($importRow['product_name']) ? $importRow['product_name'] : '') . '". Re-download the template and keep ID columns.';
			return NULL;
		}
		return $matches[0];
	}

	public function typeOptions(array $features)
	{
		$opts = array();
		if (!empty($features['has_textbook'])) {
			$opts[] = 'Textbook';
		}
		if (!empty($features['has_notebook'])) {
			$opts[] = 'Notebook';
		}
		if (!empty($features['has_stationery'])) {
			$opts[] = 'Stationery';
		}
		return $opts;
	}

	protected function normalizeType($type)
	{
		$t = strtolower(trim((string)$type));
		if ($t === 'textbooks') {
			$t = 'textbook';
		}
		if ($t === 'notebooks') {
			$t = 'notebook';
		}
		return $t;
	}

	protected function normalizeGradeAgeType($value)
	{
		$v = strtolower(trim((string)$value));
		if ($v === 'grades') {
			$v = 'grade';
		}
		if ($v === 'ages') {
			$v = 'age';
		}
		return $v;
	}

	protected function writeHeaderRow($sheet, array $headers)
	{
		foreach ($headers as $i => $header) {
			$sheet->setCellValueByColumnAndRow($i + 1, 1, $header);
		}
		$sheet->getStyle('A1:' . Coordinate::stringFromColumnIndex(count($headers)) . '1')->getFont()->setBold(TRUE);
	}

	protected function headerColumnMap(array $headers)
	{
		$map = array();
		foreach ($headers as $i => $header) {
			$key = str_replace('*', '', $header);
			$map[$key] = Coordinate::stringFromColumnIndex($i + 1);
		}
		return $map;
	}

	protected function buildHeaderMap(array $headerRow)
	{
		$map = array();
		foreach ($headerRow as $i => $raw) {
			$key = strtolower(trim((string)$raw));
			$key = str_replace('*', '', $key);
			$key = str_replace(array('-', ' '), '_', $key);
			$key = preg_replace('/_+/', '_', $key);
			if ($key === '') {
				continue;
			}
			if ($key === 'product' || $key === 'name') {
				$key = 'product_name';
			}
			if ($key === 'qty' || $key === 'quantity' || $key === 'stock' || $key === 'opening_qty') {
				$key = 'qty';
			}
			if ($key === 'system' || $key === 'system_qty' || $key === 'system_stock' || $key === 'current_stock') {
				$key = 'system_count';
			}
			if ($key === 'physical' || $key === 'physical_qty' || $key === 'physical_stock' || $key === 'counted_qty' || $key === 'count') {
				$key = 'physical_count';
			}
			if ($key === 'grade_age' || $key === 'select_grade_age') {
				$key = 'grade_age_type';
			}
			if ($key === 'color') {
				$key = 'colour';
			}
			if ($key === 'ref_id' || $key === 'product_id') {
				$key = 'item_ref_id';
			}
			$map[$key] = $i;
		}
		return $map;
	}
}
