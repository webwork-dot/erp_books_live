<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

/**
 * Bulk import for textbooks, notebooks, stationery, and individual products
 * (legacy tables + erp_products dual-write). Matching is by ISBN only.
 */
class Book_product_import_model extends CI_Model
{
	const TEXTBOOK_HEADERS = array(
		'product_name*', 'isbn*', 'publisher*', 'board*', 'grade_age_type*',
		'grades', 'ages', 'subjects*', 'types',
		'min_quantity*', 'product_description*', 'gst_percentage*', 'cost_price', 'mrp*', 'selling_price*',
		'sku', 'product_code', 'hsn', 'days_to_exchange', 'pointers',
		'packaging_length', 'packaging_width', 'packaging_height', 'packaging_weight',
		'meta_title', 'meta_keywords', 'meta_description',
		'is_individual', 'is_set', 'status',
	);

	const NOTEBOOK_HEADERS = array(
		'product_name*', 'brand*', 'min_quantity*', 'product_description*',
		'gst_percentage*', 'cost_price', 'mrp*', 'selling_price*',
		'types', 'isbn*', 'sku', 'size', 'binding_type', 'no_of_pages',
		'days_to_exchange', 'pointers',
		'packaging_length', 'packaging_width', 'packaging_height', 'packaging_weight',
		'product_code', 'hsn',
		'meta_title', 'meta_keywords', 'meta_description',
		'is_individual', 'is_set', 'status',
	);

	const NOTEBOOK_BINDING_TYPES = array('center_binding', 'perfect_binding', 'spiral_binding');

	const STATIONERY_HEADERS = array(
		'category*', 'product_name*', 'brand*', 'colour*',
		'min_quantity*', 'product_description*', 'gst_percentage*', 'cost_price', 'mrp*', 'selling_price*',
		'isbn*', 'sku', 'product_code', 'days_to_exchange', 'pointers',
		'packaging_length', 'packaging_width', 'packaging_height', 'packaging_weight',
		'gst_type', 'hsn',
		'meta_title', 'meta_keywords', 'meta_description',
		'is_individual', 'is_set', 'status',
	);

	const INDIVIDUAL_HEADERS = array(
		'category*', 'subcategory*', 'product_name*', 'display_name', 'isbn*', 'barcode', 'sku',
		'min_quantity*', 'days_to_exchange', 'product_origin*', 'product_description*',
		'packaging_length', 'packaging_width', 'packaging_height', 'packaging_weight',
		'gst_percentage*', 'hsn', 'cost_price', 'mrp*', 'selling_price*',
		'meta_title', 'meta_keywords', 'meta_description', 'status',
	);

	const STATIONERY_GST_TYPES = array('igst', 'cgst_sgst');

	const TEMPLATE_DATA_ROWS = 500;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Product_model');
	}

	protected function bootstrapSpreadsheet()
	{
		static $bootstrapped = FALSE;
		if ($bootstrapped)
		{
			return;
		}
		$autoload = APPPATH . 'vendor/autoload.php';
		if (!file_exists($autoload))
		{
			throw new RuntimeException('Composer autoload not found. Run composer install in application/.');
		}
		require_once $autoload;
		$bootstrapped = TRUE;
	}

	/**
	 * System (POS / internal) imports: name, ISBN, MRP and selling price are required.
	 * gst_percentage and hsn are optional; blank values keep the stored value on update.
	 */
	const SYSTEM_HEADERS = array(
		'product_name*', 'isbn*', 'mrp*', 'selling_price*', 'gst_percentage', 'hsn',
	);

	/**
	 * Textbook system template: same required fields as SYSTEM_HEADERS, plus optional publisher.
	 */
	const TEXTBOOK_SYSTEM_HEADERS = array(
		'product_name*', 'isbn*', 'publisher', 'mrp*', 'selling_price*', 'gst_percentage', 'hsn',
	);

	protected function isSystemTarget($import_target)
	{
		return (strtolower(trim((string) $import_target)) === 'system');
	}

	/**
	 * Expected headers for parsing an uploaded file.
	 * In system mode, only product_name*, isbn*, mrp*, selling_price* are required,
	 * while all other columns from the full template remain accepted if present.
	 */
	protected function expectedHeadersForParse(array $full_headers, $is_system)
	{
		if (!$is_system)
		{
			return $full_headers;
		}
		$system_required = array('product_name', 'isbn', 'mrp', 'selling_price');
		$out = array();
		foreach ($full_headers as $h)
		{
			$base = $this->stripRequiredMarker($h);
			$out[] = in_array($base, $system_required, TRUE) ? ($base . '*') : $base;
		}
		return $out;
	}

	/**
	 * @param	int		$vendor_id
	 * @param	string	$import_target	'website' or 'system'
	 * @return	Spreadsheet
	 */
	public function buildTextbookTemplate($vendor_id, $import_target = 'website')
	{
		$this->bootstrapSpreadsheet();
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Textbooks');

		if ($this->isSystemTarget($import_target))
		{
			$this->writeHeaderRow($sheet, self::TEXTBOOK_SYSTEM_HEADERS);
			$sheet->fromArray(array('Sample Mathematics Book', '9780000000001', 'Sample Publisher', '500', '450', '5', '4901'), NULL, 'A2');
			return $spreadsheet;
		}

		$this->writeHeaderRow($sheet, self::TEXTBOOK_HEADERS);
		$sheet->fromArray(array(
			'Sample Mathematics Book', '9780000000001', 'Sample Publisher', 'CBSE', 'grade',
			'Class 5, Class 6', '', 'Mathematics', 'Textbook',
			'1', 'Sample product description', '5', '400', '500', '450',
			'SKU-001', 'PC-001', '4901', '7', 'Key highlights here',
			'25', '20', '2', '400',
			'Meta title', 'math, textbook', 'Meta description',
			'1', '1', 'active',
		), NULL, 'A2');
		$this->attachWebsiteTemplateExtras($spreadsheet, 'textbook', $vendor_id, self::TEMPLATE_DATA_ROWS);

		return $spreadsheet;
	}

	/**
	 * @param	int		$vendor_id
	 * @param	string	$import_target	'website' or 'system'
	 * @return	Spreadsheet
	 */
	public function buildNotebookTemplate($vendor_id, $import_target = 'website')
	{
		$this->bootstrapSpreadsheet();
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Notebooks');

		if ($this->isSystemTarget($import_target))
		{
			$this->writeHeaderRow($sheet, self::SYSTEM_HEADERS);
			$sheet->fromArray(array('Sample Ruled Notebook', '9780000000002', '120', '100', '5', '4820'), NULL, 'A2');
			return $spreadsheet;
		}

		$this->writeHeaderRow($sheet, self::NOTEBOOK_HEADERS);
		$sheet->fromArray(array(
			'Sample Ruled Notebook', 'Sample Brand', '1', 'Sample notebook description',
			'5', '80', '120', '100',
			'Notebook', '9780000000002', 'NB-001', 'A4', 'spiral_binding', '200',
			'7', 'Durable cover',
			'30', '21', '1', '250',
			'PC-NB-001', '4820',
			'Meta title', 'notebook', 'Meta description',
			'1', '1', 'active',
		), NULL, 'A2');
		$this->attachWebsiteTemplateExtras($spreadsheet, 'notebook', $vendor_id, self::TEMPLATE_DATA_ROWS);

		return $spreadsheet;
	}

	/**
	 * @param	int		$vendor_id
	 * @param	string	$import_target	'website' or 'system'
	 * @return	Spreadsheet
	 */
	public function buildStationeryTemplate($vendor_id, $import_target = 'website')
	{
		$this->bootstrapSpreadsheet();
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Stationery');

		if ($this->isSystemTarget($import_target))
		{
			$this->writeHeaderRow($sheet, self::SYSTEM_HEADERS);
			$sheet->fromArray(array('Sample Ballpoint Pen', '9780000000003', '50', '45', '12', '9608'), NULL, 'A2');
			return $spreadsheet;
		}

		$this->writeHeaderRow($sheet, self::STATIONERY_HEADERS);
		$sheet->fromArray(array(
			'Pens & Pencils', 'Sample Ballpoint Pen', 'Sample Brand', 'Blue',
			'1', 'Smooth writing ballpoint pen', '12', '40', '50', '45',
			'9780000000003', 'ST-001', 'PC-ST-001', '7', 'Key features here',
			'15', '2', '2', '20',
			'igst', '9608',
			'Meta title', 'pen, stationery', 'Meta description',
			'1', '1', 'active',
		), NULL, 'A2');
		$this->attachWebsiteTemplateExtras($spreadsheet, 'stationery', $vendor_id, self::TEMPLATE_DATA_ROWS);

		return $spreadsheet;
	}

	/**
	 * Blank website template for individual products.
	 *
	 * @param	int	$vendor_id
	 * @return	Spreadsheet
	 */
	public function buildIndividualTemplate($vendor_id)
	{
		$this->bootstrapSpreadsheet();
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Individual Products');
		$this->writeHeaderRow($sheet, self::INDIVIDUAL_HEADERS);
		$sheet->fromArray(array(
			'Sample Category', 'Sample Subcategory', 'Sample Individual Product', 'Sample Display Name',
			'9780000000004', '8900000000004', 'IND-001',
			'1', '7', 'India', 'Sample individual product description',
			'20', '15', '5', '300',
			'18', '6109', '250', '499', '449',
			'Meta title', 'individual, product', 'Meta description', 'active',
		), NULL, 'A2');
		$this->attachWebsiteTemplateExtras($spreadsheet, 'individual', $vendor_id, self::TEMPLATE_DATA_ROWS);

		return $spreadsheet;
	}

	/**
	 * Website-column workbook filled with the vendor's current products.
	 *
	 * @param	string	$type		textbook|notebook|stationery|individual
	 * @param	int		$vendor_id
	 * @return	Spreadsheet
	 */
	public function buildCatalogExport($type, $vendor_id)
	{
		$this->bootstrapSpreadsheet();
		$headers = $this->websiteHeaders($type);
		$rows = $this->exportCatalogRows($type, $vendor_id);
		$data_rows = max(count($rows) + 25, 25);

		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle($this->catalogSheetTitle($type));
		$this->writeHeaderRow($sheet, $headers, $data_rows);

		$excel_row = 2;
		foreach ($rows as $row)
		{
			$this->writeExportDataRow($sheet, $headers, $row, $excel_row);
			$excel_row++;
		}

		$this->attachWebsiteTemplateExtras($spreadsheet, $type, $vendor_id, $data_rows);
		return $spreadsheet;
	}

	/**
	 * Website header list for a catalog type.
	 *
	 * @param	string	$type
	 * @return	array
	 */
	public function websiteHeaders($type)
	{
		if ($type === 'textbook')
		{
			return self::TEXTBOOK_HEADERS;
		}
		if ($type === 'notebook')
		{
			return self::NOTEBOOK_HEADERS;
		}
		if ($type === 'individual')
		{
			return self::INDIVIDUAL_HEADERS;
		}
		return self::STATIONERY_HEADERS;
	}

	/**
	 * @param	string	$file_path
	 * @param	int		$vendor_id
	 * @return	array
	 */
	public function importTextbooks($file_path, $vendor_id, $import_target = 'website')
	{
		$this->bootstrapSpreadsheet();
		$is_system = (strtolower(trim((string) $import_target)) === 'system');
		$rows = $this->parseImportFile($file_path, $this->expectedHeadersForParse(self::TEXTBOOK_HEADERS, $is_system));
		$lookups = $this->loadTextbookLookups($vendor_id);
		$results = array('total' => 0, 'created' => 0, 'updated' => 0, 'failed' => 0, 'rows' => array());

		foreach ($rows as $item)
		{
			$line = $item['line'];
			$row = $item['data'];
			$results['total']++;

			try
			{
				$parsed = $this->validateAndParseTextbookRow($row, $lookups, $is_system);
				$status = $this->upsertTextbook($vendor_id, $parsed);
				$results[$status]++;
				$results['rows'][] = array('line' => $line, 'status' => $status, 'message' => ucfirst($status) . ': ' . $parsed['product_name']);
			}
			catch (Exception $e)
			{
				$results['failed']++;
				$results['rows'][] = array('line' => $line, 'status' => 'failed', 'message' => $e->getMessage());
			}
		}

		return $results;
	}

	/**
	 * @param	string	$file_path
	 * @param	int		$vendor_id
	 * @param	string	$import_target	'website' or 'system'
	 * @return	array
	 */
	public function importNotebooks($file_path, $vendor_id, $import_target = 'website')
	{
		$this->bootstrapSpreadsheet();
		$is_system = (strtolower(trim((string) $import_target)) === 'system');
		$rows = $this->parseImportFile($file_path, $this->expectedHeadersForParse(self::NOTEBOOK_HEADERS, $is_system));
		$lookups = $this->loadNotebookLookups($vendor_id);
		$results = array('total' => 0, 'created' => 0, 'updated' => 0, 'failed' => 0, 'rows' => array());

		foreach ($rows as $item)
		{
			$line = $item['line'];
			$row = $item['data'];
			$results['total']++;

			try
			{
				$parsed = $this->validateAndParseNotebookRow($row, $lookups, $is_system);
				$status = $this->upsertNotebook($vendor_id, $parsed);
				$results[$status]++;
				$results['rows'][] = array('line' => $line, 'status' => $status, 'message' => ucfirst($status) . ': ' . $parsed['product_name']);
			}
			catch (Exception $e)
			{
				$results['failed']++;
				$results['rows'][] = array('line' => $line, 'status' => 'failed', 'message' => $e->getMessage());
			}
		}

		return $results;
	}

	/**
	 * @param	string	$file_path
	 * @param	int		$vendor_id
	 * @param	string	$import_target	'website' or 'system'
	 * @return	array
	 */
	public function importStationery($file_path, $vendor_id, $import_target = 'website')
	{
		$this->bootstrapSpreadsheet();
		$is_system = (strtolower(trim((string) $import_target)) === 'system');
		$rows = $this->parseImportFile($file_path, $this->expectedHeadersForParse(self::STATIONERY_HEADERS, $is_system));
		$lookups = $this->loadStationeryLookups($vendor_id);
		$results = array('total' => 0, 'created' => 0, 'updated' => 0, 'failed' => 0, 'rows' => array());

		foreach ($rows as $item)
		{
			$line = $item['line'];
			$row = $item['data'];
			$results['total']++;

			try
			{
				$parsed = $this->validateAndParseStationeryRow($row, $lookups, $is_system);
				$status = $this->upsertStationery($vendor_id, $parsed);
				$results[$status]++;
				$results['rows'][] = array('line' => $line, 'status' => $status, 'message' => ucfirst($status) . ': ' . $parsed['product_name']);
			}
			catch (Exception $e)
			{
				$results['failed']++;
				$results['rows'][] = array('line' => $line, 'status' => 'failed', 'message' => $e->getMessage());
			}
		}

		return $results;
	}

	/**
	 * Dry-run preview of a bulk import file against the vendor's current database.
	 * Returns counts (to_create, to_update, errors) and editable row payloads.
	 *
	 * @param	string	$type			'textbook'|'notebook'|'stationery'|'individual'
	 * @param	string	$file_path
	 * @param	int		$vendor_id
	 * @param	string	$import_target	'website'|'system'
	 * @return	array
	 */
	public function previewImport($type, $file_path, $vendor_id, $import_target = 'website')
	{
		$this->bootstrapSpreadsheet();
		if ($type === 'individual')
		{
			$import_target = 'website';
		}
		$is_system = (strtolower(trim((string) $import_target)) === 'system');
		$headers = $this->websiteHeaders($type);
		$table = $this->catalogTable($type);
		$lookups = $this->loadCatalogLookups($type, $vendor_id);

		$rows = $this->parseImportFile($file_path, $this->expectedHeadersForParse($headers, $is_system));
		$preview = array(
			'type' => $type,
			'import_target' => $is_system ? 'system' : 'website',
			'columns' => $this->websiteColumnKeys($type),
			'total' => 0,
			'to_create' => 0,
			'to_update' => 0,
			'errors' => 0,
			'lookup_options' => $this->loadLookupOptionLists($type, $vendor_id),
			'new_masters' => array(),
			'rows' => array(),
		);
		$seen_isbns = array();

		$trackNewMaster = function($label, $value) use (&$preview) {
			$clean = trim((string) $value);
			if ($clean === '')
			{
				return;
			}
			if (!isset($preview['new_masters'][$label]))
			{
				$preview['new_masters'][$label] = array();
			}
			$k = strtolower($clean);
			if (!isset($preview['new_masters'][$label][$k]))
			{
				$preview['new_masters'][$label][$k] = $clean;
			}
		};

		foreach ($rows as $item)
		{
			$line = $item['line'];
			$raw = $item['data'];
			$preview['total']++;

			$entry = array(
				'line' => $line,
				'action' => 'create',
				'existing_id' => 0,
				'existing_name' => '',
				'matched_by' => '',
				'error' => '',
				'raw' => $raw,
				'product_name' => isset($raw['product_name']) ? (string) $raw['product_name'] : '',
				'isbn' => isset($raw['isbn']) ? (string) $raw['isbn'] : '',
				'sku' => isset($raw['sku']) ? (string) $raw['sku'] : '',
				'mrp' => isset($raw['mrp']) ? (string) $raw['mrp'] : '',
				'selling_price' => isset($raw['selling_price']) ? (string) $raw['selling_price'] : '',
				'gst_percentage' => isset($raw['gst_percentage']) ? (string) $raw['gst_percentage'] : '',
				'hsn' => isset($raw['hsn']) ? (string) $raw['hsn'] : '',
				'status' => isset($raw['status']) && trim((string) $raw['status']) !== '' ? strtolower(trim((string) $raw['status'])) : 'active',
				'show_on_website' => $is_system ? 0 : 1,
				'publisher' => isset($raw['publisher']) ? trim((string) $raw['publisher']) : '',
				'board' => isset($raw['board']) ? trim((string) $raw['board']) : '',
				'grades' => isset($raw['grades']) ? trim((string) $raw['grades']) : '',
				'ages' => isset($raw['ages']) ? trim((string) $raw['ages']) : '',
				'subjects' => isset($raw['subjects']) ? trim((string) $raw['subjects']) : '',
				'types' => isset($raw['types']) ? trim((string) $raw['types']) : '',
				'brand' => isset($raw['brand']) ? trim((string) $raw['brand']) : '',
				'category' => isset($raw['category']) ? trim((string) $raw['category']) : '',
				'colour' => isset($raw['colour']) ? trim((string) $raw['colour']) : '',
				'new_flags' => array(),
			);

			if ($type === 'textbook' && $entry['publisher'] !== '' && !isset($lookups['publishers'][$this->normalizeLookupName($entry['publisher'])]))
			{
				$entry['new_flags']['publisher'] = TRUE;
				$trackNewMaster('Publishers', $entry['publisher']);
			}

			$entry['values'] = $this->previewValuesFromRaw($raw, $preview['columns']);
			$entry['subcategory'] = isset($raw['subcategory']) ? trim((string) $raw['subcategory']) : '';

			if (!$is_system)
			{
				if ($type === 'textbook')
				{
					if ($entry['board'] !== '' && !isset($lookups['boards'][$this->normalizeLookupName($entry['board'])]))
					{
						$entry['new_flags']['board'] = TRUE;
						$trackNewMaster('Boards', $entry['board']);
					}
					foreach ($this->splitList($entry['grades']) as $g)
					{
						if (!isset($lookups['grades'][$this->normalizeLookupName($g)]))
						{
							$entry['new_flags']['grades'][] = $g;
							$trackNewMaster('Grades', $g);
						}
					}
					foreach ($this->splitList($entry['subjects']) as $s)
					{
						if (!isset($lookups['subjects'][$this->normalizeLookupName($s)]))
						{
							$entry['new_flags']['subjects'][] = $s;
							$trackNewMaster('Subjects', $s);
						}
					}
				}
				elseif ($type === 'notebook')
				{
					if ($entry['brand'] !== '' && !isset($lookups['brands'][$this->normalizeLookupName($entry['brand'])]))
					{
						$entry['new_flags']['brand'] = TRUE;
						$trackNewMaster('Brands', $entry['brand']);
					}
				}
				elseif ($type === 'individual')
				{
					$category_key = $this->normalizeLookupName($entry['category']);
					$category_id = ($category_key !== '' && isset($lookups['categories'][$category_key])) ? (int) $lookups['categories'][$category_key] : 0;
					if ($entry['category'] !== '' && $category_id <= 0)
					{
						$entry['new_flags']['category'] = TRUE;
						$trackNewMaster('Categories', $entry['category']);
					}
					if ($entry['subcategory'] !== '')
					{
						$sub_key = $category_id . '|' . $this->normalizeLookupName($entry['subcategory']);
						if ($category_id <= 0 || empty($lookups['subcategories'][$sub_key]))
						{
							$entry['new_flags']['subcategory'] = TRUE;
							$trackNewMaster('Subcategories', $entry['subcategory']);
						}
					}
				}
				else
				{
					if ($entry['category'] !== '' && !isset($lookups['categories'][$this->normalizeLookupName($entry['category'])]))
					{
						$entry['new_flags']['category'] = TRUE;
						$trackNewMaster('Categories', $entry['category']);
					}
					if ($entry['brand'] !== '' && !isset($lookups['brands'][$this->normalizeLookupName($entry['brand'])]))
					{
						$entry['new_flags']['brand'] = TRUE;
						$trackNewMaster('Brands', $entry['brand']);
					}
					if ($entry['colour'] !== '' && !isset($lookups['colours'][$this->normalizeLookupName($entry['colour'])]))
					{
						$entry['new_flags']['colour'] = TRUE;
						$trackNewMaster('Colours', $entry['colour']);
					}
				}
			}

			try
			{
				$parsed = $this->parseCatalogRow($type, $raw, $lookups, $is_system, TRUE);
				$isbn_key = strtolower(trim((string) $parsed['isbn']));
				if ($isbn_key === '')
				{
					throw new RuntimeException('ISBN is required.');
				}
				if (isset($seen_isbns[$isbn_key]))
				{
					throw new RuntimeException('ISBN "' . $parsed['isbn'] . '" is repeated in this file (also on row ' . $seen_isbns[$isbn_key] . ').');
				}
				$seen_isbns[$isbn_key] = $line;

				$existing = $this->findExistingLegacyRow($table, $vendor_id, $parsed['isbn']);
				if (!empty($existing))
				{
					$entry['action'] = 'update';
					$entry['existing_id'] = (int) $existing['id'];
					$entry['existing_name'] = isset($existing['product_name']) ? (string) $existing['product_name'] : '';
					$entry['matched_by'] = 'ISBN';
					$preview['to_update']++;
				}
				else
				{
					$entry['action'] = 'create';
					$preview['to_create']++;
				}

				$parsed = $this->withKeptSystemFields($parsed, $existing);
				if (empty($parsed['cost_price_provided']) && !empty($existing) && array_key_exists('cost_price', $existing))
				{
					$parsed['cost_price'] = $existing['cost_price'];
				}

				$entry['product_name'] = $parsed['product_name'];
				$entry['isbn'] = (string) ($parsed['isbn'] !== NULL ? $parsed['isbn'] : '');
				$entry['sku'] = (string) (isset($parsed['sku']) && $parsed['sku'] !== NULL ? $parsed['sku'] : '');
				$entry['mrp'] = (string) $parsed['mrp'];
				$entry['selling_price'] = (string) $parsed['selling_price'];
				$entry['gst_percentage'] = (string) $parsed['gst_percentage'];
				$entry['hsn'] = (string) (isset($parsed['hsn']) && $parsed['hsn'] !== NULL ? $parsed['hsn'] : '');
				$entry['status'] = $parsed['status'];
				$entry['show_on_website'] = isset($parsed['show_on_website']) ? (int) $parsed['show_on_website'] : ($is_system ? 0 : 1);
				$entry['values']['isbn'] = $entry['isbn'];
				$entry['values']['product_name'] = $entry['product_name'];
				$entry['values']['status'] = $entry['status'];
				if (isset($parsed['cost_price']) && $parsed['cost_price'] !== NULL && $parsed['cost_price'] !== '')
				{
					$entry['values']['cost_price'] = (string) $parsed['cost_price'];
				}
			}
			catch (Exception $e)
			{
				$entry['action'] = 'error';
				$entry['error'] = $e->getMessage();
				$preview['errors']++;
			}

			$preview['rows'][] = $entry;
		}

		return $preview;
	}

	/**
	 * Commit edited rows submitted from the preview screen.
	 *
	 * @param	string	$type			'textbook'|'notebook'|'stationery'|'individual'
	 * @param	int		$vendor_id
	 * @param	array	$submitted_rows
	 * @param	string	$import_target	'website'|'system'
	 * @return	array
	 */
	public function commitPreviewRows($type, $vendor_id, array $submitted_rows, $import_target = 'website')
	{
		if ($type === 'individual')
		{
			$import_target = 'website';
		}
		$is_system = (strtolower(trim((string) $import_target)) === 'system');
		$lookups = $this->loadCatalogLookups($type, $vendor_id);
		$columns = $this->websiteColumnKeys($type);

		$results = array('total' => 0, 'created' => 0, 'updated' => 0, 'failed' => 0, 'rows' => array());
		$seen_isbns = array();

		foreach ($submitted_rows as $sub)
		{
			if (empty($sub['include']))
			{
				continue;
			}
			$results['total']++;
			$line = isset($sub['line']) ? (int) $sub['line'] : 0;

			$raw = array();
			if (!empty($sub['raw_json']))
			{
				$decoded = json_decode((string) $sub['raw_json'], TRUE);
				if (is_array($decoded))
				{
					$raw = $decoded;
				}
			}
			elseif (!empty($sub['raw']) && is_array($sub['raw']))
			{
				$raw = $sub['raw'];
			}

			foreach ($columns as $field)
			{
				if (isset($sub[$field]))
				{
					$raw[$field] = is_array($sub[$field])
						? implode(', ', array_filter(array_map('trim', $sub[$field])))
						: trim((string) $sub[$field]);
				}
				elseif (isset($sub['values'][$field]))
				{
					$raw[$field] = is_array($sub['values'][$field])
						? implode(', ', array_filter(array_map('trim', $sub['values'][$field])))
						: trim((string) $sub['values'][$field]);
				}
			}

			try
			{
				$parsed = $this->parseCatalogRow($type, $raw, $lookups, $is_system, FALSE);
				$isbn_key = strtolower(trim((string) $parsed['isbn']));
				if ($isbn_key === '')
				{
					throw new RuntimeException('ISBN is required.');
				}
				if (isset($seen_isbns[$isbn_key]))
				{
					throw new RuntimeException('ISBN "' . $parsed['isbn'] . '" is repeated in this file (also on row ' . $seen_isbns[$isbn_key] . ').');
				}
				$seen_isbns[$isbn_key] = $line;

				if (isset($sub['show_on_website']) && ($sub['show_on_website'] === '0' || $sub['show_on_website'] === '1' || $sub['show_on_website'] === 0 || $sub['show_on_website'] === 1))
				{
					$parsed['show_on_website'] = (int) $sub['show_on_website'];
				}

				$status = $this->upsertCatalogRow($type, $vendor_id, $parsed);

				$results[$status]++;
				$results['rows'][] = array(
					'line' => $line,
					'status' => $status,
					'message' => ucfirst($status) . ': ' . $parsed['product_name'],
				);
			}
			catch (Exception $e)
			{
				$results['failed']++;
				$results['rows'][] = array(
					'line' => $line,
					'status' => 'failed',
					'message' => $e->getMessage(),
				);
			}
		}

		return $results;
	}

	/**
	 * Writes the header row. Code-like columns (ISBN, SKU, product code, HSN) are
	 * formatted as Text for the data rows so Excel shows 13-digit ISBNs in full
	 * instead of scientific notation (e.g. 9.78E+12).
	 */
	protected function writeHeaderRow($sheet, array $headers, $data_rows = NULL)
	{
		if ($data_rows === NULL)
		{
			$data_rows = self::TEMPLATE_DATA_ROWS;
		}
		$text_cols = array('isbn', 'sku', 'product_code', 'hsn', 'barcode');
		foreach ($headers as $i => $header)
		{
			$sheet->setCellValueByColumnAndRow($i + 1, 1, $header);
			if (in_array($this->stripRequiredMarker($header), $text_cols, TRUE))
			{
				$letter = Coordinate::stringFromColumnIndex($i + 1);
				$sheet->getStyle($letter . '2:' . $letter . ((int) $data_rows + 1))
					->getNumberFormat()
					->setFormatCode(NumberFormat::FORMAT_TEXT);
			}
		}
	}

	/**
	 * Converts a raw spreadsheet cell value to a clean string. Whole-number floats
	 * (ISBNs saved by Excel as numbers) are written without decimals or exponent.
	 */
	protected function cellValueToString($value)
	{
		if (is_float($value) && floor($value) == $value && abs($value) < 1e15)
		{
			return sprintf('%.0f', $value);
		}
		return trim((string) $value);
	}

	protected function addReferenceSheets(Spreadsheet $spreadsheet, $vendor_id, $include_boards)
	{
		$refs = array();
		$refs['Publishers'] = $this->addNameSheet($spreadsheet, 'Publishers', $this->fetchNames('erp_textbook_publishers', $vendor_id));

		if ($include_boards)
		{
			$this->db->select('board_name AS name');
			$this->db->from('erp_school_boards');
			$this->db->where('(vendor_id IS NULL OR vendor_id = ' . (int) $vendor_id . ')', NULL, FALSE);
			$this->db->where('status', 'active');
			$this->db->order_by('board_name', 'ASC');
			$boards = array_column($this->db->get()->result_array(), 'name');
			$refs['Boards'] = $this->addNameSheet($spreadsheet, 'Boards', $boards);
			$refs['Grades'] = $this->addNameSheet($spreadsheet, 'Grades', $this->fetchNames('erp_textbook_grades', $vendor_id));
			$refs['Ages'] = $this->addNameSheet($spreadsheet, 'Ages', $this->fetchNames('erp_textbook_ages', $vendor_id));
			$refs['Subjects'] = $this->addNameSheet($spreadsheet, 'Subjects', $this->fetchNames('erp_textbook_subjects', $vendor_id));
		}

		$refs['Types'] = $this->addNameSheet($spreadsheet, 'Types', $this->fetchNames('erp_textbook_types', $vendor_id));

		return $refs;
	}

	protected function fetchNames($table, $vendor_id, $active_only = TRUE)
	{
		$this->db->select('name');
		$this->db->from($table);
		$this->db->where('vendor_id', (int) $vendor_id);
		if ($active_only)
		{
			$this->db->where('status', 'active');
		}
		$this->db->order_by('name', 'ASC');
		return array_column($this->db->get()->result_array(), 'name');
	}

	protected function addNameSheet(Spreadsheet $spreadsheet, $title, array $names)
	{
		$sheet = $spreadsheet->createSheet();
		$sheet->setTitle($title);
		$sheet->setCellValue('A1', 'name');
		$row = 2;
		if (empty($names))
		{
			$sheet->setCellValue('A2', '(none configured - add in system first)');
			return array('title' => $title, 'last_row' => 2);
		}
		foreach ($names as $name)
		{
			$sheet->setCellValue('A' . $row, $name);
			$row++;
		}

		return array('title' => $title, 'last_row' => $row - 1);
	}

	protected function sheetListFormula(array $ref)
	{
		$title = str_replace("'", "''", $ref['title']);
		return "'" . $title . "'!\$A\$2:\$A\$" . (int) $ref['last_row'];
	}

	protected function headerColumnMap(array $headers)
	{
		$map = array();
		foreach ($headers as $i => $header)
		{
			$key = str_replace('*', '', $header);
			$map[$key] = Coordinate::stringFromColumnIndex($i + 1);
		}
		return $map;
	}

	protected function applyTextbookDropdowns($sheet, array $refSheets, $data_rows = NULL)
	{
		$cols = $this->headerColumnMap(self::TEXTBOOK_HEADERS);
		$endRow = (($data_rows === NULL) ? self::TEMPLATE_DATA_ROWS : (int) $data_rows) + 1;

		if (isset($refSheets['Publishers']))
		{
			$this->applyListValidation($sheet, $cols['publisher'], 2, $endRow, $this->sheetListFormula($refSheets['Publishers']), FALSE, 'Publisher', 'Pick an existing publisher or type a new name. An existing name keeps its saved id. A new name is added on import.');
		}
		if (isset($refSheets['Boards']))
		{
			$this->applyListValidation($sheet, $cols['board'], 2, $endRow, $this->sheetListFormula($refSheets['Boards']), FALSE, 'Board', 'Pick an existing board or type a new name. An existing name keeps its saved id. A new name is added on import.');
		}
		$this->applyListValidation($sheet, $cols['grade_age_type'], 2, $endRow, '"grade,age"', TRUE, 'Grade or Age', 'Choose grade or age.');
		if (isset($refSheets['Grades']))
		{
			$this->applyListValidation($sheet, $cols['grades'], 2, $endRow, $this->sheetListFormula($refSheets['Grades']), FALSE, 'Grades', 'Pick an existing grade or type names, comma-separated. An existing name keeps its saved id. A new name is added on import.');
		}
		if (isset($refSheets['Ages']))
		{
			$this->applyListValidation($sheet, $cols['ages'], 2, $endRow, $this->sheetListFormula($refSheets['Ages']), FALSE, 'Ages', 'Pick an existing age or type names, comma-separated. An existing name keeps its saved id. A new name is added on import.');
		}
		if (isset($refSheets['Subjects']))
		{
			$this->applyListValidation($sheet, $cols['subjects'], 2, $endRow, $this->sheetListFormula($refSheets['Subjects']), FALSE, 'Subjects', 'Pick an existing subject or type names, comma-separated. An existing name keeps its saved id. A new name is added on import.');
		}
		if (isset($refSheets['Types']))
		{
			$this->applyListValidation($sheet, $cols['types'], 2, $endRow, $this->sheetListFormula($refSheets['Types']), FALSE, 'Types', 'Pick an existing type or type names, comma-separated. An existing name keeps its saved id. A new name is added on import.');
		}
		$this->applyListValidation($sheet, $cols['is_individual'], 2, $endRow, '"0,1"', TRUE, 'Is Individual', '1 = yes, 0 = no.');
		$this->applyListValidation($sheet, $cols['is_set'], 2, $endRow, '"0,1"', TRUE, 'Is Set', '1 = yes, 0 = no.');
		$this->applyListValidation($sheet, $cols['status'], 2, $endRow, '"active,inactive"', TRUE, 'Status', 'Product visibility status.');
	}

	protected function applyNotebookDropdowns($sheet, array $refSheets, $data_rows = NULL)
	{
		$cols = $this->headerColumnMap(self::NOTEBOOK_HEADERS);
		$endRow = (($data_rows === NULL) ? self::TEMPLATE_DATA_ROWS : (int) $data_rows) + 1;

		if (isset($refSheets['Publishers']))
		{
			$this->applyListValidation($sheet, $cols['brand'], 2, $endRow, $this->sheetListFormula($refSheets['Publishers']), FALSE, 'Brand', 'Pick an existing brand or type a new name. An existing name keeps its saved id. A new name is added on import.');
		}
		if (isset($refSheets['Types']))
		{
			$this->applyListValidation($sheet, $cols['types'], 2, $endRow, $this->sheetListFormula($refSheets['Types']), FALSE, 'Types', 'Pick an existing type or type names, comma-separated. An existing name keeps its saved id. A new name is added on import.');
		}
		$this->applyListValidation($sheet, $cols['binding_type'], 2, $endRow, '"center_binding,perfect_binding,spiral_binding"', FALSE, 'Binding Type', 'Select binding type or type the value manually.');
		$this->applyListValidation($sheet, $cols['is_individual'], 2, $endRow, '"0,1"', TRUE, 'Is Individual', '1 = yes, 0 = no.');
		$this->applyListValidation($sheet, $cols['is_set'], 2, $endRow, '"0,1"', TRUE, 'Is Set', '1 = yes, 0 = no.');
		$this->applyListValidation($sheet, $cols['status'], 2, $endRow, '"active,inactive"', TRUE, 'Status', 'Product visibility status.');
	}

	protected function addStationeryReferenceSheets(Spreadsheet $spreadsheet, $vendor_id)
	{
		$refs = array();
		$refs['Categories'] = $this->addNameSheet($spreadsheet, 'Categories', $this->fetchNames('erp_stationery_categories', $vendor_id));
		$refs['Brands'] = $this->addNameSheet($spreadsheet, 'Brands', $this->fetchNames('erp_stationery_brands', $vendor_id));
		$refs['Colours'] = $this->addNameSheet($spreadsheet, 'Colours', $this->fetchNames('erp_stationery_colours', $vendor_id));

		return $refs;
	}

	protected function applyStationeryDropdowns($sheet, array $refSheets, $data_rows = NULL)
	{
		$cols = $this->headerColumnMap(self::STATIONERY_HEADERS);
		$endRow = (($data_rows === NULL) ? self::TEMPLATE_DATA_ROWS : (int) $data_rows) + 1;

		if (isset($refSheets['Categories']))
		{
			$this->applyListValidation($sheet, $cols['category'], 2, $endRow, $this->sheetListFormula($refSheets['Categories']), FALSE, 'Category', 'Pick an existing category or type a new name. An existing name keeps its saved id. A new name is added on import.');
		}
		if (isset($refSheets['Brands']))
		{
			$this->applyListValidation($sheet, $cols['brand'], 2, $endRow, $this->sheetListFormula($refSheets['Brands']), FALSE, 'Brand', 'Pick an existing brand or type a new name. An existing name keeps its saved id. A new name is added on import.');
		}
		if (isset($refSheets['Colours']))
		{
			$this->applyListValidation($sheet, $cols['colour'], 2, $endRow, $this->sheetListFormula($refSheets['Colours']), FALSE, 'Colour', 'Pick an existing colour or type a new name. An existing name keeps its saved id. A new name is added on import.');
		}
		$this->applyListValidation($sheet, $cols['gst_type'], 2, $endRow, '"igst,cgst_sgst"', FALSE, 'GST Type', 'Select igst or cgst_sgst, or leave blank.');
		$this->applyListValidation($sheet, $cols['is_individual'], 2, $endRow, '"0,1"', TRUE, 'Is Individual', '1 = yes, 0 = no.');
		$this->applyListValidation($sheet, $cols['is_set'], 2, $endRow, '"0,1"', TRUE, 'Is Set', '1 = yes, 0 = no.');
		$this->applyListValidation($sheet, $cols['status'], 2, $endRow, '"active,inactive"', TRUE, 'Status', 'Product visibility status.');
	}

	/**
	 * @param	string	$column		Column letter
	 * @param	bool	$strict		When FALSE, a name that is not in the list can still be typed. Import then saves the existing id or adds the new name.
	 */
	protected function applyListValidation($sheet, $column, $startRow, $endRow, $formula, $strict, $promptTitle = '', $prompt = '')
	{
		if ($column === '' || $formula === '')
		{
			return;
		}

		$template = new DataValidation();
		$template->setType(DataValidation::TYPE_LIST);
		$template->setErrorStyle($strict ? DataValidation::STYLE_STOP : DataValidation::STYLE_INFORMATION);
		$template->setAllowBlank(TRUE);
		$template->setShowDropDown(TRUE);
		$template->setShowInputMessage(TRUE);
		$template->setShowErrorMessage($strict);
		$template->setFormula1($formula);
		if ($promptTitle !== '')
		{
			$template->setPromptTitle($promptTitle);
		}
		if ($prompt !== '')
		{
			$template->setPrompt($prompt);
		}
		if ($strict)
		{
			$template->setErrorTitle('Invalid value');
			$template->setError('Please choose a value from the dropdown list.');
		}

		$sheet->setDataValidation($column . $startRow . ':' . $column . $endRow, $template);
	}

	protected function saveSpreadsheetToTemp(Spreadsheet $spreadsheet, $prefix)
	{
		$path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $prefix . '_' . uniqid() . '.xlsx';
		$writer = new Xlsx($spreadsheet);
		$writer->save($path);
		return $path;
	}

	protected function parseImportFile($file_path, array $expected_headers)
	{
		$spreadsheet = IOFactory::load($file_path);
		$sheet = $spreadsheet->getSheet(0);
		$highestRow = (int) $sheet->getHighestDataRow();
		$highestCol = $sheet->getHighestDataColumn();

		if ($highestRow < 2)
		{
			throw new RuntimeException('The file has no data rows.');
		}

		$headerRow = $sheet->rangeToArray('A1:' . $highestCol . '1', NULL, TRUE, FALSE)[0];
		$headerMap = $this->buildHeaderMap($headerRow, $expected_headers);

		$rows = array();
		for ($r = 2; $r <= $highestRow; $r++)
		{
			$lineValues = $sheet->rangeToArray('A' . $r . ':' . $highestCol . $r, NULL, TRUE, FALSE)[0];
			$data = array();
			$hasValue = FALSE;
			foreach ($headerMap as $key => $colIndex)
			{
				$value = isset($lineValues[$colIndex]) ? $this->cellValueToString($lineValues[$colIndex]) : '';
				$data[$key] = $value;
				if ($value !== '')
				{
					$hasValue = TRUE;
				}
			}
			if (!$hasValue)
			{
				continue;
			}
			$rows[] = array('line' => $r, 'data' => $data);
		}

		if (empty($rows))
		{
			throw new RuntimeException('No non-empty data rows found.');
		}

		return $rows;
	}

	protected function buildHeaderMap(array $headerRow, array $expected_headers)
	{
		$normalizedExpected = array();
		foreach ($expected_headers as $header)
		{
			$normalizedExpected[$this->normalizeHeaderKey($header)] = $this->stripRequiredMarker($header);
		}

		$map = array();
		foreach ($headerRow as $index => $cell)
		{
			$key = $this->normalizeHeaderKey($cell);
			if (isset($normalizedExpected[$key]))
			{
				$map[$normalizedExpected[$key]] = $index;
			}
		}

		$missing = array();
		foreach ($expected_headers as $header)
		{
			if (strpos($header, '*') !== FALSE)
			{
				$key = $this->stripRequiredMarker($header);
				if (!isset($map[$key]))
				{
					$missing[] = $header;
				}
			}
		}

		if (!empty($missing))
		{
			throw new RuntimeException('Missing required columns: ' . implode(', ', $missing));
		}

		return $map;
	}

	protected function normalizeHeaderKey($value)
	{
		return strtolower(trim(str_replace('*', '', (string) $value)));
	}

	protected function stripRequiredMarker($header)
	{
		return str_replace('*', '', $header);
	}

	protected function loadTextbookLookups($vendor_id)
	{
		return array(
			'vendor_id' => (int) $vendor_id,
			'publishers' => $this->nameIdMap('erp_textbook_publishers', $vendor_id),
			'boards' => $this->boardNameIdMap($vendor_id),
			'grades' => $this->nameIdMap('erp_textbook_grades', $vendor_id),
			'ages' => $this->nameIdMap('erp_textbook_ages', $vendor_id),
			'subjects' => $this->nameIdMap('erp_textbook_subjects', $vendor_id),
			'types' => $this->nameIdMap('erp_textbook_types', $vendor_id),
		);
	}

	protected function loadNotebookLookups($vendor_id)
	{
		return array(
			'vendor_id' => (int) $vendor_id,
			'brands' => $this->nameIdMap('erp_textbook_publishers', $vendor_id),
			'types' => $this->nameIdMap('erp_textbook_types', $vendor_id),
		);
	}

	protected function loadStationeryLookups($vendor_id)
	{
		return array(
			'vendor_id' => (int) $vendor_id,
			'categories' => $this->nameIdMap('erp_stationery_categories', $vendor_id),
			'brands' => $this->nameIdMap('erp_stationery_brands', $vendor_id),
			'colours' => $this->nameIdMap('erp_stationery_colours', $vendor_id),
		);
	}

	protected function loadLookupOptionLists($type, $vendor_id)
	{
		if ($type === 'textbook')
		{
			$boards = array();
			$this->db->select('board_name');
			$this->db->from('erp_school_boards');
			$this->db->where('(vendor_id IS NULL OR vendor_id = ' . (int) $vendor_id . ')', NULL, FALSE);
			$this->db->order_by('board_name', 'ASC');
			foreach ($this->db->get()->result_array() as $b)
			{
				if (trim((string) $b['board_name']) !== '')
				{
					$boards[] = trim((string) $b['board_name']);
				}
			}
			return array(
				'publishers' => $this->fetchNames('erp_textbook_publishers', $vendor_id, FALSE),
				'boards' => $boards,
				'grades' => $this->fetchNames('erp_textbook_grades', $vendor_id, FALSE),
				'ages' => $this->fetchNames('erp_textbook_ages', $vendor_id, FALSE),
				'subjects' => $this->fetchNames('erp_textbook_subjects', $vendor_id, FALSE),
				'types' => $this->fetchNames('erp_textbook_types', $vendor_id, FALSE),
			);
		}
		if ($type === 'notebook')
		{
			return array(
				'brands' => $this->fetchNames('erp_textbook_publishers', $vendor_id, FALSE),
				'types' => $this->fetchNames('erp_textbook_types', $vendor_id, FALSE),
			);
		}
		if ($type === 'individual')
		{
			$parents = array();
			$subs = array();
			$this->db->select('name, parent_id');
			$this->db->from('erp_individual_product_categories');
			$this->db->where('vendor_id', (int) $vendor_id);
			$this->db->order_by('name', 'ASC');
			foreach ($this->db->get()->result_array() as $cat)
			{
				$name = trim((string) $cat['name']);
				if ($name === '')
				{
					continue;
				}
				if (empty($cat['parent_id']))
				{
					$parents[] = $name;
				}
				else
				{
					$subs[] = $name;
				}
			}
			return array(
				'categories' => $parents,
				'subcategories' => $subs,
			);
		}
		return array(
			'categories' => $this->fetchNames('erp_stationery_categories', $vendor_id, FALSE),
			'brands' => $this->fetchNames('erp_stationery_brands', $vendor_id, FALSE),
			'colours' => $this->fetchNames('erp_stationery_colours', $vendor_id, FALSE),
		);
	}

	protected function resolveOrCreateLookup($table, $vendor_id, $name, array &$lookupMap, $dry_run = FALSE, $name_col = 'name')
	{
		$name = trim((string) $name);
		if ($name === '')
		{
			throw new RuntimeException('Lookup name cannot be empty.');
		}

		$key = $this->normalizeLookupName($name);
		if (isset($lookupMap[$key]))
		{
			return (int) $lookupMap[$key];
		}

		if ($dry_run)
		{
			return 0;
		}

		$now = date('Y-m-d H:i:s');
		$this->db->insert($table, array(
			'vendor_id' => (int) $vendor_id,
			$name_col => $name,
			'status' => 'active',
			'created_at' => $now,
			'updated_at' => $now,
		));
		$id = (int) $this->db->insert_id();
		if ($id <= 0)
		{
			throw new RuntimeException('Failed to create lookup "' . $name . '".');
		}

		$lookupMap[$key] = $id;
		return $id;
	}

	protected function resolveOrCreateNames(array $names, $table, $vendor_id, array &$lookupMap, $dry_run = FALSE, $name_col = 'name')
	{
		$ids = array();
		foreach ($names as $name)
		{
			$clean = trim((string) $name);
			if ($clean === '')
			{
				continue;
			}
			$ids[] = $this->resolveOrCreateLookup($table, $vendor_id, $clean, $lookupMap, $dry_run, $name_col);
		}
		return $dry_run ? $ids : array_values(array_unique($ids));
	}

	protected function resolveOrCreateStationeryLookup($table, $vendor_id, $name, array &$lookupMap, $dry_run = FALSE)
	{
		return $this->resolveOrCreateLookup($table, $vendor_id, $name, $lookupMap, $dry_run, 'name');
	}

	protected function nameIdMap($table, $vendor_id)
	{
		$this->db->select('id, name, status');
		$this->db->from($table);
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->order_by('status', 'DESC');
		$this->db->order_by('id', 'ASC');
		return $this->preferActiveNameIdMap($this->db->get()->result_array(), 'name');
	}

	protected function boardNameIdMap($vendor_id)
	{
		$this->db->select('id, board_name, status');
		$this->db->from('erp_school_boards');
		$this->db->where('(vendor_id IS NULL OR vendor_id = ' . (int) $vendor_id . ')', NULL, FALSE);
		$this->db->order_by('status', 'DESC');
		$this->db->order_by('id', 'ASC');
		return $this->preferActiveNameIdMap($this->db->get()->result_array(), 'board_name');
	}

	/**
	 * Map a normalized master name to its stored id. An active row wins when the same name exists more than once.
	 *
	 * @param	array	$rows
	 * @param	string	$name_col
	 * @return	array
	 */
	protected function preferActiveNameIdMap(array $rows, $name_col)
	{
		$map = array();
		$active = array();
		foreach ($rows as $row)
		{
			$key = $this->normalizeLookupName(isset($row[$name_col]) ? $row[$name_col] : '');
			if ($key === '')
			{
				continue;
			}
			$is_active = (isset($row['status']) && $row['status'] === 'active');
			if (!isset($map[$key]) || ($is_active && empty($active[$key])))
			{
				$map[$key] = (int) $row['id'];
				$active[$key] = $is_active;
			}
		}
		return $map;
	}

	protected function normalizeLookupName($name)
	{
		return strtolower(trim((string) $name));
	}

	protected function resolveNames(array $names, array $lookupMap, $label)
	{
		$ids = array();
		foreach ($names as $name)
		{
			$key = $this->normalizeLookupName($name);
			if ($key === '')
			{
				continue;
			}
			if (!isset($lookupMap[$key]))
			{
				throw new RuntimeException($label . ' "' . $name . '" not found.');
			}
			$ids[] = $lookupMap[$key];
		}
		return array_values(array_unique($ids));
	}

	protected function splitList($value)
	{
		if ($value === '')
		{
			return array();
		}
		$parts = preg_split('/\s*,\s*/', $value);
		$out = array();
		foreach ($parts as $part)
		{
			$part = trim($part);
			if ($part !== '')
			{
				$out[] = $part;
			}
		}
		return $out;
	}

	protected function requireField(array $row, $key, $label = NULL)
	{
		if (!isset($row[$key]) || trim((string) $row[$key]) === '')
		{
			throw new RuntimeException(($label ?: $key) . ' is required.');
		}
		return trim((string) $row[$key]);
	}

	protected function optionalField(array $row, $key)
	{
		return isset($row[$key]) ? trim((string) $row[$key]) : '';
	}

	protected function parseBool01($value, $default = 0)
	{
		if ($value === '' || $value === NULL)
		{
			return (int) $default;
		}
		$v = strtolower(trim((string) $value));
		if (in_array($v, array('1', 'yes', 'true', 'y'), TRUE))
		{
			return 1;
		}
		if (in_array($v, array('0', 'no', 'false', 'n'), TRUE))
		{
			return 0;
		}
		return (int) $default;
	}

	protected function parseStatus($value)
	{
		$v = strtolower(trim((string) $value));
		if ($v === '' || $v === 'active')
		{
			return 'active';
		}
		if ($v === 'inactive')
		{
			return 'inactive';
		}
		throw new RuntimeException('status must be active or inactive.');
	}

	protected function validateAndParseTextbookRow(array $row, array &$lookups, $is_system = FALSE, $dry_run = FALSE)
	{
		$vendor_id = isset($lookups['vendor_id']) ? (int) $lookups['vendor_id'] : 0;
		$product_name = $this->requireField($row, 'product_name', 'product_name');
		$isbn = $this->requireField($row, 'isbn', 'isbn');

		$publisher_id = 0;
		$publisher_name = $is_system ? $this->optionalField($row, 'publisher') : $this->requireField($row, 'publisher', 'publisher');
		$publisher_provided = ($publisher_name !== '');
		if ($publisher_provided)
		{
			$publisher_id = $this->resolveOrCreateLookup('erp_textbook_publishers', $vendor_id, $publisher_name, $lookups['publishers'], $dry_run, 'name');
		}

		$board_id = 0;
		$board_name = $is_system ? $this->optionalField($row, 'board') : $this->requireField($row, 'board', 'board');
		$board_provided = ($board_name !== '');
		if ($board_provided)
		{
			$board_id = $this->resolveOrCreateLookup('erp_school_boards', $vendor_id, $board_name, $lookups['boards'], $dry_run, 'board_name');
		}

		$grade_age_raw = $is_system ? $this->optionalField($row, 'grade_age_type') : $this->requireField($row, 'grade_age_type', 'grade_age_type');
		$grade_age_type = $grade_age_raw !== '' ? strtolower($grade_age_raw) : NULL;
		if ($grade_age_type !== NULL && !in_array($grade_age_type, array('grade', 'age'), TRUE))
		{
			throw new RuntimeException('grade_age_type must be grade or age.');
		}

		$grade_ids = array();
		$age_ids = array();
		if ($grade_age_type === 'grade')
		{
			$grade_ids = $this->resolveOrCreateNames($this->splitList($this->optionalField($row, 'grades')), 'erp_textbook_grades', $vendor_id, $lookups['grades'], $dry_run);
			if (!$is_system && empty($grade_ids))
			{
				throw new RuntimeException('grades is required when grade_age_type is grade.');
			}
		}
		elseif ($grade_age_type === 'age')
		{
			$age_ids = $this->resolveOrCreateNames($this->splitList($this->optionalField($row, 'ages')), 'erp_textbook_ages', $vendor_id, $lookups['ages'], $dry_run);
			if (!$is_system && empty($age_ids))
			{
				throw new RuntimeException('ages is required when grade_age_type is age.');
			}
		}

		$subjects_raw = $is_system ? $this->optionalField($row, 'subjects') : $this->requireField($row, 'subjects', 'subjects');
		$subject_ids = $subjects_raw !== '' ? $this->resolveOrCreateNames($this->splitList($subjects_raw), 'erp_textbook_subjects', $vendor_id, $lookups['subjects'], $dry_run) : array();
		$type_ids = $this->resolveOrCreateNames($this->splitList($this->optionalField($row, 'types')), 'erp_textbook_types', $vendor_id, $lookups['types'], $dry_run);

		$min_qty_raw = $is_system ? $this->optionalField($row, 'min_quantity') : $this->requireField($row, 'min_quantity', 'min_quantity');
		$min_quantity = ($min_qty_raw !== '') ? (int) $min_qty_raw : 1;
		if ($min_quantity < 1)
		{
			throw new RuntimeException('min_quantity must be at least 1.');
		}

		$product_description = $is_system ? $this->optionalField($row, 'product_description') : $this->requireField($row, 'product_description', 'product_description');
		$gst_raw = $is_system ? $this->optionalField($row, 'gst_percentage') : $this->requireField($row, 'gst_percentage', 'gst_percentage');
		$gst_percentage = ($gst_raw !== '') ? (float) $gst_raw : 0.0;
		$mrp = (float) $this->requireField($row, 'mrp', 'mrp');
		$selling_price = (float) $this->requireField($row, 'selling_price', 'selling_price');
		$cost = $this->parseCostPriceField($row);

		if ($mrp < $selling_price)
		{
			throw new RuntimeException('MRP must be greater than or equal to selling_price.');
		}

		$status = $this->parseStatus($this->optionalField($row, 'status'));

		return array(
			'is_system' => $is_system ? 1 : 0,
			'gst_percentage_provided' => $gst_raw !== '',
			'hsn_provided' => $this->optionalField($row, 'hsn') !== '',
			'cost_price_provided' => $cost['provided'],
			'cost_price' => $cost['value'],
			'publisher_provided' => $publisher_provided,
			'board_provided' => $board_provided,
			'product_name' => $product_name,
			'isbn' => $isbn,
			'sku' => $this->nullable($this->optionalField($row, 'sku')),
			'publisher_id' => $publisher_id,
			'board_id' => $board_id,
			'grade_age_type' => $grade_age_type,
			'grade_ids' => $grade_ids,
			'age_ids' => $age_ids,
			'subject_ids' => $subject_ids,
			'type_ids' => $type_ids,
			'min_quantity' => $min_quantity,
			'product_description' => $product_description,
			'gst_percentage' => $gst_percentage,
			'mrp' => $mrp,
			'selling_price' => $selling_price,
			'product_code' => $this->nullable($this->optionalField($row, 'product_code')),
			'hsn' => $this->nullable($this->optionalField($row, 'hsn')),
			'days_to_exchange' => $this->nullableInt($this->optionalField($row, 'days_to_exchange')),
			'pointers' => $this->nullable($this->optionalField($row, 'pointers')),
			'packaging_length' => $this->nullableFloat($this->optionalField($row, 'packaging_length')),
			'packaging_width' => $this->nullableFloat($this->optionalField($row, 'packaging_width')),
			'packaging_height' => $this->nullableFloat($this->optionalField($row, 'packaging_height')),
			'packaging_weight' => $this->nullableFloat($this->optionalField($row, 'packaging_weight')),
			'meta_title' => $this->nullable($this->optionalField($row, 'meta_title')),
			'meta_keywords' => $this->nullable($this->optionalField($row, 'meta_keywords')),
			'meta_description' => $this->nullable($this->optionalField($row, 'meta_description')),
			'is_individual' => $this->parseBool01($this->optionalField($row, 'is_individual'), 0),
			'is_set' => $this->parseBool01($this->optionalField($row, 'is_set'), 0),
			'status' => $status,
			'show_on_website' => $is_system ? 0 : 1,
		);
	}

	protected function validateAndParseNotebookRow(array $row, array &$lookups, $is_system = FALSE, $dry_run = FALSE)
	{
		$vendor_id = isset($lookups['vendor_id']) ? (int) $lookups['vendor_id'] : 0;
		$product_name = $this->requireField($row, 'product_name', 'product_name');

		$brand_id = 0;
		$brand_name = $is_system ? $this->optionalField($row, 'brand') : $this->requireField($row, 'brand', 'brand');
		$brand_provided = ($brand_name !== '');
		if ($brand_provided)
		{
			$brand_id = $this->resolveOrCreateLookup('erp_textbook_publishers', $vendor_id, $brand_name, $lookups['brands'], $dry_run, 'name');
		}

		$min_qty_raw = $is_system ? $this->optionalField($row, 'min_quantity') : $this->requireField($row, 'min_quantity', 'min_quantity');
		$min_quantity = ($min_qty_raw !== '') ? (int) $min_qty_raw : 1;
		if ($min_quantity < 1)
		{
			throw new RuntimeException('min_quantity must be at least 1.');
		}

		$product_description = $is_system ? $this->optionalField($row, 'product_description') : $this->requireField($row, 'product_description', 'product_description');
		$gst_raw = $is_system ? $this->optionalField($row, 'gst_percentage') : $this->requireField($row, 'gst_percentage', 'gst_percentage');
		$gst_percentage = ($gst_raw !== '') ? (float) $gst_raw : 0.0;
		$mrp = (float) $this->requireField($row, 'mrp', 'mrp');
		$selling_price = (float) $this->requireField($row, 'selling_price', 'selling_price');
		$cost = $this->parseCostPriceField($row);

		if ($mrp < $selling_price)
		{
			throw new RuntimeException('MRP must be greater than or equal to selling_price.');
		}

		$binding_type = $this->nullable($this->optionalField($row, 'binding_type'));
		if ($binding_type !== NULL && !in_array($binding_type, self::NOTEBOOK_BINDING_TYPES, TRUE))
		{
			throw new RuntimeException('binding_type must be one of: ' . implode(', ', self::NOTEBOOK_BINDING_TYPES));
		}

		$type_ids = $this->resolveOrCreateNames($this->splitList($this->optionalField($row, 'types')), 'erp_textbook_types', $vendor_id, $lookups['types'], $dry_run);
		$isbn = $this->requireField($row, 'isbn', 'isbn');
		$sku = $this->nullable($this->optionalField($row, 'sku'));

		return array(
			'is_system' => $is_system ? 1 : 0,
			'gst_percentage_provided' => $gst_raw !== '',
			'hsn_provided' => $this->optionalField($row, 'hsn') !== '',
			'cost_price_provided' => $cost['provided'],
			'cost_price' => $cost['value'],
			'brand_provided' => $brand_provided,
			'product_name' => $product_name,
			'brand_id' => $brand_id,
			'min_quantity' => $min_quantity,
			'product_description' => $product_description,
			'gst_percentage' => $gst_percentage,
			'mrp' => $mrp,
			'selling_price' => $selling_price,
			'type_ids' => $type_ids,
			'isbn' => $isbn,
			'sku' => $sku,
			'size' => $this->nullable($this->optionalField($row, 'size')),
			'binding_type' => $binding_type,
			'no_of_pages' => $this->nullableInt($this->optionalField($row, 'no_of_pages')),
			'days_to_exchange' => $this->nullableInt($this->optionalField($row, 'days_to_exchange')),
			'pointers' => $this->nullable($this->optionalField($row, 'pointers')),
			'packaging_length' => $this->nullableFloat($this->optionalField($row, 'packaging_length')),
			'packaging_width' => $this->nullableFloat($this->optionalField($row, 'packaging_width')),
			'packaging_height' => $this->nullableFloat($this->optionalField($row, 'packaging_height')),
			'packaging_weight' => $this->nullableFloat($this->optionalField($row, 'packaging_weight')),
			'product_code' => $this->nullable($this->optionalField($row, 'product_code')),
			'hsn' => $this->nullable($this->optionalField($row, 'hsn')),
			'meta_title' => $this->nullable($this->optionalField($row, 'meta_title')),
			'meta_keywords' => $this->nullable($this->optionalField($row, 'meta_keywords')),
			'meta_description' => $this->nullable($this->optionalField($row, 'meta_description')),
			'is_individual' => $this->parseBool01($this->optionalField($row, 'is_individual'), 0),
			'is_set' => $this->parseBool01($this->optionalField($row, 'is_set'), 0),
			'status' => $this->parseStatus($this->optionalField($row, 'status')),
			'show_on_website' => $is_system ? 0 : 1,
		);
	}

	protected function validateAndParseStationeryRow(array $row, array &$lookups, $is_system = FALSE, $dry_run = FALSE)
	{
		$vendor_id = $lookups['vendor_id'];

		$category_id = 0;
		$category_name = $is_system ? $this->optionalField($row, 'category') : $this->requireField($row, 'category', 'category');
		$category_provided = ($category_name !== '');
		if ($category_provided)
		{
			$category_id = $this->resolveOrCreateStationeryLookup(
				'erp_stationery_categories',
				$vendor_id,
				$category_name,
				$lookups['categories'],
				$dry_run
			);
		}

		$product_name = $this->requireField($row, 'product_name', 'product_name');

		$brand_id = NULL;
		$brand_name = $is_system ? $this->optionalField($row, 'brand') : $this->requireField($row, 'brand', 'brand');
		$brand_provided = ($brand_name !== '');
		if ($brand_provided)
		{
			$brand_id = $this->resolveOrCreateStationeryLookup(
				'erp_stationery_brands',
				$vendor_id,
				$brand_name,
				$lookups['brands'],
				$dry_run
			);
		}

		$colour_id = NULL;
		$colour_name = $is_system ? $this->optionalField($row, 'colour') : $this->requireField($row, 'colour', 'colour');
		$colour_provided = ($colour_name !== '');
		if ($colour_provided)
		{
			$colour_id = $this->resolveOrCreateStationeryLookup(
				'erp_stationery_colours',
				$vendor_id,
				$colour_name,
				$lookups['colours'],
				$dry_run
			);
		}

		$min_qty_raw = $is_system ? $this->optionalField($row, 'min_quantity') : $this->requireField($row, 'min_quantity', 'min_quantity');
		$min_quantity = ($min_qty_raw !== '') ? (int) $min_qty_raw : 1;
		if ($min_quantity < 1)
		{
			throw new RuntimeException('min_quantity must be at least 1.');
		}

		$product_description = $is_system ? $this->optionalField($row, 'product_description') : $this->requireField($row, 'product_description', 'product_description');
		$gst_raw = $is_system ? $this->optionalField($row, 'gst_percentage') : $this->requireField($row, 'gst_percentage', 'gst_percentage');
		$gst_percentage = ($gst_raw !== '') ? (float) $gst_raw : 0.0;
		$mrp = (float) $this->requireField($row, 'mrp', 'mrp');
		$selling_price = (float) $this->requireField($row, 'selling_price', 'selling_price');
		$cost = $this->parseCostPriceField($row);

		if ($mrp < $selling_price)
		{
			throw new RuntimeException('MRP must be greater than or equal to selling_price.');
		}

		$isbn = $this->requireField($row, 'isbn', 'isbn');

		$gst_type = $this->nullable($this->optionalField($row, 'gst_type'));
		if ($gst_type !== NULL && !in_array($gst_type, self::STATIONERY_GST_TYPES, TRUE))
		{
			throw new RuntimeException('gst_type must be igst or cgst_sgst.');
		}

		return array(
			'is_system' => $is_system ? 1 : 0,
			'gst_percentage_provided' => $gst_raw !== '',
			'hsn_provided' => $this->optionalField($row, 'hsn') !== '',
			'cost_price_provided' => $cost['provided'],
			'cost_price' => $cost['value'],
			'category_provided' => $category_provided,
			'brand_provided' => $brand_provided,
			'colour_provided' => $colour_provided,
			'category_id' => $category_id,
			'brand_id' => $brand_id,
			'colour_id' => $colour_id,
			'product_name' => $product_name,
			'min_quantity' => $min_quantity,
			'product_description' => $product_description,
			'gst_percentage' => $gst_percentage,
			'gst_type' => $gst_type,
			'mrp' => $mrp,
			'selling_price' => $selling_price,
			'isbn' => $isbn,
			'sku' => $this->nullable($this->optionalField($row, 'sku')),
			'product_code' => $this->nullable($this->optionalField($row, 'product_code')),
			'days_to_exchange' => $this->nullableInt($this->optionalField($row, 'days_to_exchange')),
			'pointers' => $this->nullable($this->optionalField($row, 'pointers')),
			'packaging_length' => $this->nullableFloat($this->optionalField($row, 'packaging_length')),
			'packaging_width' => $this->nullableFloat($this->optionalField($row, 'packaging_width')),
			'packaging_height' => $this->nullableFloat($this->optionalField($row, 'packaging_height')),
			'packaging_weight' => $this->nullableFloat($this->optionalField($row, 'packaging_weight')),
			'hsn' => $this->nullable($this->optionalField($row, 'hsn')),
			'meta_title' => $this->nullable($this->optionalField($row, 'meta_title')),
			'meta_keywords' => $this->nullable($this->optionalField($row, 'meta_keywords')),
			'meta_description' => $this->nullable($this->optionalField($row, 'meta_description')),
			'is_individual' => $this->parseBool01($this->optionalField($row, 'is_individual'), 0),
			'is_set' => $this->parseBool01($this->optionalField($row, 'is_set'), 0),
			'status' => $this->parseStatus($this->optionalField($row, 'status')),
			'show_on_website' => $is_system ? 0 : 1,
		);
	}

	/**
	 * For system imports, optional masters/GST/HSN keep existing values when blank.
	 * Never overwrite NOT NULL FKs with 0 (MySQL rejects that).
	 */
	protected function withKeptSystemFields(array $parsed, $existing)
	{
		if (empty($parsed['is_system']) || empty($existing))
		{
			return $parsed;
		}
		foreach (array('gst_percentage', 'hsn') as $field)
		{
			if (empty($parsed[$field . '_provided']) && array_key_exists($field, $existing))
			{
				$parsed[$field] = $existing[$field];
			}
		}
		$fk_keep = array(
			'publisher_provided' => 'publisher_id',
			'board_provided' => 'board_id',
			'brand_provided' => 'brand_id',
			'category_provided' => 'category_id',
			'colour_provided' => 'colour_id',
		);
		foreach ($fk_keep as $provided_flag => $id_field)
		{
			if (empty($parsed[$provided_flag]) && !empty($existing[$id_field]))
			{
				$parsed[$id_field] = (int) $existing[$id_field];
			}
		}
		return $parsed;
	}

	/**
	 * erp_textbooks.board_id / publisher_id are NOT NULL + FK. System creates with
	 * no board/publisher would otherwise insert 0 and fail the constraint.
	 */
	protected function ensureTextbookFkIds($vendor_id, array $parsed, array &$lookups)
	{
		if ((int) $parsed['publisher_id'] <= 0)
		{
			$parsed['publisher_id'] = $this->resolveOrCreateLookup(
				'erp_textbook_publishers',
				$vendor_id,
				'Unspecified',
				$lookups['publishers'],
				FALSE,
				'name'
			);
		}
		if ((int) $parsed['board_id'] <= 0)
		{
			$parsed['board_id'] = $this->resolveOrCreateLookup(
				'erp_school_boards',
				$vendor_id,
				'Unspecified',
				$lookups['boards'],
				FALSE,
				'board_name'
			);
		}
		return $parsed;
	}

	/**
	 * erp_notebooks.brand_id is NOT NULL + FK to erp_textbook_publishers.
	 */
	protected function ensureNotebookFkIds($vendor_id, array $parsed, array &$lookups)
	{
		if ((int) $parsed['brand_id'] <= 0)
		{
			$parsed['brand_id'] = $this->resolveOrCreateLookup(
				'erp_textbook_publishers',
				$vendor_id,
				'Unspecified',
				$lookups['brands'],
				FALSE,
				'name'
			);
		}
		return $parsed;
	}

	/**
	 * erp_stationery.category_id is NOT NULL + FK. brand_id / colour_id are nullable.
	 */
	protected function ensureStationeryFkIds($vendor_id, array $parsed, array &$lookups)
	{
		if ((int) $parsed['category_id'] <= 0)
		{
			$parsed['category_id'] = $this->resolveOrCreateStationeryLookup(
				'erp_stationery_categories',
				$vendor_id,
				'Unspecified',
				$lookups['categories'],
				FALSE
			);
		}
		if (isset($parsed['brand_id']) && (int) $parsed['brand_id'] === 0)
		{
			$parsed['brand_id'] = NULL;
		}
		if (isset($parsed['colour_id']) && (int) $parsed['colour_id'] === 0)
		{
			$parsed['colour_id'] = NULL;
		}
		return $parsed;
	}

	protected function nullable($value)
	{
		$value = trim((string) $value);
		return $value === '' ? NULL : $value;
	}

	protected function nullableInt($value)
	{
		$value = trim((string) $value);
		if ($value === '')
		{
			return NULL;
		}
		return (int) $value;
	}

	protected function nullableFloat($value)
	{
		$value = trim((string) $value);
		if ($value === '')
		{
			return NULL;
		}
		return (float) $value;
	}

	protected function findExistingLegacyRow($table, $vendor_id, $isbn, $sku = NULL, $product_name = NULL)
	{
		$isbn = trim((string) $isbn);
		if ($isbn === '')
		{
			throw new RuntimeException('ISBN is required.');
		}

		$this->load->helper('common');
		$this->db->from($table);
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->where('TRIM(isbn) = ' . $this->db->escape($isbn), NULL, FALSE);
		if (function_exists('catalog_not_deleted'))
		{
			catalog_not_deleted($table);
		}
		$matches = $this->db->get()->result_array();
		if (count($matches) > 1)
		{
			throw new RuntimeException('Multiple products found with ISBN "' . $isbn . '".');
		}
		if (count($matches) === 1)
		{
			return $matches[0];
		}

		return NULL;
	}

	protected function upsertTextbook($vendor_id, array $parsed)
	{
		$this->db->trans_start();

		$existing = $this->findExistingLegacyRow('erp_textbooks', $vendor_id, $parsed['isbn']);
		$is_update = !empty($existing);
		$parsed = $this->withKeptSystemFields($parsed, $existing);
		if (!empty($parsed['is_system']) && ((int) $parsed['board_id'] <= 0 || (int) $parsed['publisher_id'] <= 0))
		{
			$lookups = $this->loadTextbookLookups($vendor_id);
			$parsed = $this->ensureTextbookFkIds($vendor_id, $parsed, $lookups);
		}
		if ((int) $parsed['board_id'] <= 0 || (int) $parsed['publisher_id'] <= 0)
		{
			throw new RuntimeException('publisher and board are required (database foreign keys).');
		}
		$now = date('Y-m-d H:i:s');

		$legacy_data = array(
			'publisher_id' => $parsed['publisher_id'],
			'board_id' => $parsed['board_id'],
			'grade_age_type' => $parsed['grade_age_type'],
			'product_name' => $parsed['product_name'],
			'isbn' => $parsed['isbn'],
			'min_quantity' => $parsed['min_quantity'],
			'days_to_exchange' => $parsed['days_to_exchange'],
			'pointers' => $parsed['pointers'],
			'product_description' => $parsed['product_description'],
			'packaging_length' => $parsed['packaging_length'],
			'packaging_width' => $parsed['packaging_width'],
			'packaging_height' => $parsed['packaging_height'],
			'packaging_weight' => $parsed['packaging_weight'],
			'gst_percentage' => $parsed['gst_percentage'],
			'hsn' => $parsed['hsn'],
			'product_code' => $parsed['product_code'],
			'sku' => $parsed['sku'],
			'mrp' => $parsed['mrp'],
			'selling_price' => $parsed['selling_price'],
			'cost_price' => $this->resolvedCostPrice($parsed, $existing, $is_update),
			'meta_title' => $parsed['meta_title'],
			'meta_keywords' => $parsed['meta_keywords'],
			'meta_description' => $parsed['meta_description'],
			'is_individual' => $parsed['is_individual'],
			'is_set' => $parsed['is_set'],
			'status' => $parsed['status'],
			'updated_at' => $now,
		);
		if ($this->db->field_exists('show_on_website', 'erp_textbooks'))
		{
			$legacy_data['show_on_website'] = isset($parsed['show_on_website']) ? (int) $parsed['show_on_website'] : 1;
		}

		if ($is_update)
		{
			$textbook_id = (int) $existing['id'];
			$this->db->where('id', $textbook_id);
			$this->db->where('vendor_id', (int) $vendor_id);
			$this->db->update('erp_textbooks', $legacy_data);
		}
		else
		{
			$legacy_data['vendor_id'] = (int) $vendor_id;
			$legacy_data['created_at'] = $now;
			$this->db->insert('erp_textbooks', $legacy_data);
			$textbook_id = (int) $this->db->insert_id();
		}

		if ($textbook_id <= 0)
		{
			$this->db->trans_complete();
			throw new RuntimeException('Failed to save textbook.');
		}

		$show = isset($legacy_data['show_on_website']) ? (int) $legacy_data['show_on_website'] : 1;
		$product_payload = array(
			'vendor_id' => (int) $vendor_id,
			'category_id' => NULL,
			'type' => 'textbook',
			'product_name' => $legacy_data['product_name'],
			'description' => $legacy_data['product_description'],
			'status' => $this->Product_model->normalize_product_status($legacy_data['status']),
			'brand_id' => $legacy_data['publisher_id'],
			'board_id' => $legacy_data['board_id'],
			'grade_age_type' => isset($legacy_data['grade_age_type']) ? $legacy_data['grade_age_type'] : NULL,
			'grade_id' => NULL,
			'subject_id' => NULL,
			'discount' => 0,
			'discount_amount' => 0,
			'selling_price' => $legacy_data['selling_price'],
			'product_mrp' => $legacy_data['mrp'],
			'cost_price' => isset($legacy_data['cost_price']) ? $legacy_data['cost_price'] : 0,
			'gst' => $legacy_data['gst_percentage'],
			'isbn' => $legacy_data['isbn'],
			'hsn' => $legacy_data['hsn'],
			'sku' => $legacy_data['sku'],
			'product_code' => $legacy_data['product_code'],
			'pointers' => $legacy_data['pointers'],
			'quantity' => 0,
			'length' => $legacy_data['packaging_length'],
			'width' => $legacy_data['packaging_width'],
			'height' => $legacy_data['packaging_height'],
			'weight' => $legacy_data['packaging_weight'],
			'meta_title' => $legacy_data['meta_title'],
			'meta_keyword' => $legacy_data['meta_keywords'],
			'meta_description' => $legacy_data['meta_description'],
			'min_quantity' => $legacy_data['min_quantity'],
			'days_to_exchange' => isset($legacy_data['days_to_exchange']) ? $legacy_data['days_to_exchange'] : NULL,
			'no_of_pages' => NULL,
			'binding_type' => NULL,
			'material_id' => NULL,
			'is_individual' => !empty($legacy_data['is_individual']) ? 1 : 0,
			'is_set' => !empty($legacy_data['is_set']) ? 1 : 0,
			'show_on_website' => $show,
			'legacy_table' => 'erp_textbooks',
			'legacy_id' => $textbook_id,
		);

		$this->Product_model->upsert_product_by_legacy('erp_textbooks', $textbook_id, $vendor_id, $product_payload);

		$this->syncTextbookMappings($textbook_id, $parsed);
		$this->Product_model->sync_product_maps_from_legacy('erp_textbooks', $textbook_id, $vendor_id);

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE)
		{
			throw new RuntimeException('Database error while saving textbook.');
		}

		return $is_update ? 'updated' : 'created';
	}

	protected function syncTextbookMappings($textbook_id, array $parsed)
	{
		$this->db->where('textbook_id', (int) $textbook_id)->delete('erp_textbook_type_mapping');
		$this->db->where('textbook_id', (int) $textbook_id)->delete('erp_textbook_grade_mapping');
		$this->db->where('textbook_id', (int) $textbook_id)->delete('erp_textbook_age_mapping');
		$this->db->where('textbook_id', (int) $textbook_id)->delete('erp_textbook_subject_mapping');

		$now = date('Y-m-d H:i:s');
		foreach ($parsed['type_ids'] as $type_id)
		{
			$this->db->insert('erp_textbook_type_mapping', array(
				'textbook_id' => (int) $textbook_id,
				'type_id' => (int) $type_id,
				'created_at' => $now,
			));
		}
		foreach ($parsed['grade_ids'] as $grade_id)
		{
			$this->db->insert('erp_textbook_grade_mapping', array(
				'textbook_id' => (int) $textbook_id,
				'grade_id' => (int) $grade_id,
				'created_at' => $now,
			));
		}
		foreach ($parsed['age_ids'] as $age_id)
		{
			$this->db->insert('erp_textbook_age_mapping', array(
				'textbook_id' => (int) $textbook_id,
				'age_id' => (int) $age_id,
				'created_at' => $now,
			));
		}
		foreach ($parsed['subject_ids'] as $subject_id)
		{
			$this->db->insert('erp_textbook_subject_mapping', array(
				'textbook_id' => (int) $textbook_id,
				'subject_id' => (int) $subject_id,
				'created_at' => $now,
			));
		}
	}

	protected function upsertNotebook($vendor_id, array $parsed)
	{
		$this->db->trans_start();

		$existing = $this->findExistingLegacyRow('erp_notebooks', $vendor_id, $parsed['isbn']);
		$is_update = !empty($existing);
		$parsed = $this->withKeptSystemFields($parsed, $existing);
		if (!empty($parsed['is_system']) && (int) $parsed['brand_id'] <= 0)
		{
			$lookups = $this->loadNotebookLookups($vendor_id);
			$parsed = $this->ensureNotebookFkIds($vendor_id, $parsed, $lookups);
		}
		if ((int) $parsed['brand_id'] <= 0)
		{
			throw new RuntimeException('brand is required (database foreign key).');
		}
		$now = date('Y-m-d H:i:s');

		$legacy_data = array(
			'brand_id' => $parsed['brand_id'],
			'product_name' => $parsed['product_name'],
			'isbn' => $parsed['isbn'],
			'size' => $parsed['size'],
			'binding_type' => $parsed['binding_type'],
			'no_of_pages' => $parsed['no_of_pages'],
			'min_quantity' => $parsed['min_quantity'],
			'days_to_exchange' => $parsed['days_to_exchange'],
			'pointers' => $parsed['pointers'],
			'product_description' => $parsed['product_description'],
			'packaging_length' => $parsed['packaging_length'],
			'packaging_width' => $parsed['packaging_width'],
			'packaging_height' => $parsed['packaging_height'],
			'packaging_weight' => $parsed['packaging_weight'],
			'gst_percentage' => $parsed['gst_percentage'],
			'hsn' => $parsed['hsn'],
			'product_code' => $parsed['product_code'],
			'sku' => $parsed['sku'],
			'mrp' => $parsed['mrp'],
			'selling_price' => $parsed['selling_price'],
			'cost_price' => $this->resolvedCostPrice($parsed, $existing, $is_update),
			'meta_title' => $parsed['meta_title'],
			'meta_keywords' => $parsed['meta_keywords'],
			'meta_description' => $parsed['meta_description'],
			'is_individual' => $parsed['is_individual'],
			'is_set' => $parsed['is_set'],
			'status' => $parsed['status'],
			'updated_at' => $now,
		);
		if ($this->db->field_exists('show_on_website', 'erp_notebooks'))
		{
			$legacy_data['show_on_website'] = isset($parsed['show_on_website']) ? (int) $parsed['show_on_website'] : 1;
		}

		if ($is_update)
		{
			$notebook_id = (int) $existing['id'];
			$this->db->where('id', $notebook_id);
			$this->db->where('vendor_id', (int) $vendor_id);
			$this->db->update('erp_notebooks', $legacy_data);
		}
		else
		{
			$legacy_data['vendor_id'] = (int) $vendor_id;
			$legacy_data['created_at'] = $now;
			$this->db->insert('erp_notebooks', $legacy_data);
			$notebook_id = (int) $this->db->insert_id();
		}

		if ($notebook_id <= 0)
		{
			$this->db->trans_complete();
			throw new RuntimeException('Failed to save notebook.');
		}

		$show = isset($legacy_data['show_on_website']) ? (int) $legacy_data['show_on_website'] : 1;
		$product_payload = array(
			'vendor_id' => (int) $vendor_id,
			'category_id' => NULL,
			'type' => 'notebook',
			'product_name' => $legacy_data['product_name'],
			'description' => $legacy_data['product_description'],
			'status' => $this->Product_model->normalize_product_status($legacy_data['status']),
			'brand_id' => $legacy_data['brand_id'],
			'board_id' => NULL,
			'grade_id' => NULL,
			'subject_id' => NULL,
			'discount' => 0,
			'discount_amount' => 0,
			'selling_price' => $legacy_data['selling_price'],
			'product_mrp' => $legacy_data['mrp'],
			'cost_price' => isset($legacy_data['cost_price']) ? $legacy_data['cost_price'] : 0,
			'gst' => $legacy_data['gst_percentage'],
			'isbn' => $legacy_data['isbn'],
			'hsn' => $legacy_data['hsn'],
			'sku' => $legacy_data['sku'],
			'product_code' => $legacy_data['product_code'],
			'pointers' => $legacy_data['pointers'],
			'quantity' => 0,
			'length' => $legacy_data['packaging_length'],
			'width' => $legacy_data['packaging_width'],
			'height' => $legacy_data['packaging_height'],
			'weight' => $legacy_data['packaging_weight'],
			'meta_title' => $legacy_data['meta_title'],
			'meta_keyword' => $legacy_data['meta_keywords'],
			'meta_description' => $legacy_data['meta_description'],
			'product_origin' => NULL,
			'gender' => NULL,
			'size_chart_id' => NULL,
			'no_of_pages' => $legacy_data['no_of_pages'],
			'binding_type' => $legacy_data['binding_type'],
			'size' => isset($legacy_data['size']) ? $legacy_data['size'] : NULL,
			'material_id' => NULL,
			'min_quantity' => $legacy_data['min_quantity'],
			'days_to_exchange' => isset($legacy_data['days_to_exchange']) ? $legacy_data['days_to_exchange'] : NULL,
			'is_individual' => !empty($legacy_data['is_individual']) ? 1 : 0,
			'is_set' => !empty($legacy_data['is_set']) ? 1 : 0,
			'show_on_website' => $show,
			'legacy_table' => 'erp_notebooks',
			'legacy_id' => $notebook_id,
		);

		$this->Product_model->upsert_product_by_legacy('erp_notebooks', $notebook_id, $vendor_id, $product_payload);

		$this->syncNotebookMappings($notebook_id, $parsed);
		$this->Product_model->sync_product_maps_from_legacy('erp_notebooks', $notebook_id, $vendor_id);

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE)
		{
			throw new RuntimeException('Database error while saving notebook.');
		}

		return $is_update ? 'updated' : 'created';
	}

	protected function syncNotebookMappings($notebook_id, array $parsed)
	{
		$this->db->where('notebook_id', (int) $notebook_id)->delete('erp_notebook_type_mapping');
		foreach ($parsed['type_ids'] as $type_id)
		{
			$this->db->insert('erp_notebook_type_mapping', array(
				'notebook_id' => (int) $notebook_id,
				'type_id' => (int) $type_id,
			));
		}
	}

	protected function upsertStationery($vendor_id, array $parsed)
	{
		$this->db->trans_start();

		$existing = $this->findExistingLegacyRow('erp_stationery', $vendor_id, $parsed['isbn']);
		$is_update = !empty($existing);
		$parsed = $this->withKeptSystemFields($parsed, $existing);
		if (!empty($parsed['is_system']) && (int) $parsed['category_id'] <= 0)
		{
			$lookups = $this->loadStationeryLookups($vendor_id);
			$parsed = $this->ensureStationeryFkIds($vendor_id, $parsed, $lookups);
		}
		elseif (!empty($parsed['is_system']))
		{
			if (isset($parsed['brand_id']) && (int) $parsed['brand_id'] === 0)
			{
				$parsed['brand_id'] = NULL;
			}
			if (isset($parsed['colour_id']) && (int) $parsed['colour_id'] === 0)
			{
				$parsed['colour_id'] = NULL;
			}
		}
		if ((int) $parsed['category_id'] <= 0)
		{
			throw new RuntimeException('category is required (database foreign key).');
		}
		$now = date('Y-m-d H:i:s');

		$legacy_data = array(
			'category_id' => $parsed['category_id'],
			'brand_id' => $parsed['brand_id'],
			'colour_id' => $parsed['colour_id'],
			'product_name' => $parsed['product_name'],
			'isbn' => $parsed['isbn'],
			'sku' => $parsed['sku'],
			'product_code' => $parsed['product_code'],
			'min_quantity' => $parsed['min_quantity'],
			'days_to_exchange' => $parsed['days_to_exchange'],
			'pointers' => $parsed['pointers'],
			'product_description' => $parsed['product_description'],
			'packaging_length' => $parsed['packaging_length'],
			'packaging_width' => $parsed['packaging_width'],
			'packaging_height' => $parsed['packaging_height'],
			'packaging_weight' => $parsed['packaging_weight'],
			'gst_percentage' => $parsed['gst_percentage'],
			'gst_type' => $parsed['gst_type'],
			'hsn' => $parsed['hsn'],
			'mrp' => $parsed['mrp'],
			'selling_price' => $parsed['selling_price'],
			'cost_price' => $this->resolvedCostPrice($parsed, $existing, $is_update),
			'meta_title' => $parsed['meta_title'],
			'meta_keywords' => $parsed['meta_keywords'],
			'meta_description' => $parsed['meta_description'],
			'is_individual' => $parsed['is_individual'],
			'is_set' => $parsed['is_set'],
			'status' => $parsed['status'],
			'updated_at' => $now,
		);
		if ($this->db->field_exists('show_on_website', 'erp_stationery'))
		{
			$legacy_data['show_on_website'] = isset($parsed['show_on_website']) ? (int) $parsed['show_on_website'] : 1;
		}

		if ($is_update)
		{
			$stationery_id = (int) $existing['id'];
			$this->db->where('id', $stationery_id);
			$this->db->where('vendor_id', (int) $vendor_id);
			$this->db->update('erp_stationery', $legacy_data);
		}
		else
		{
			$legacy_data['vendor_id'] = (int) $vendor_id;
			$legacy_data['created_at'] = $now;
			$this->db->insert('erp_stationery', $legacy_data);
			$stationery_id = (int) $this->db->insert_id();
		}

		if ($stationery_id <= 0)
		{
			$this->db->trans_complete();
			throw new RuntimeException('Failed to save stationery product.');
		}

		$show = isset($legacy_data['show_on_website']) ? (int) $legacy_data['show_on_website'] : 1;
		$product_payload = array(
			'vendor_id' => (int) $vendor_id,
			'category_id' => $parsed['category_id'],
			'type' => 'stationery',
			'product_name' => $legacy_data['product_name'],
			'description' => $legacy_data['product_description'],
			'status' => $this->Product_model->normalize_product_status($legacy_data['status']),
			'brand_id' => isset($legacy_data['brand_id']) ? $legacy_data['brand_id'] : NULL,
			'color_id' => isset($legacy_data['colour_id']) ? $legacy_data['colour_id'] : NULL,
			'discount' => 0,
			'discount_amount' => 0,
			'selling_price' => $legacy_data['selling_price'],
			'product_mrp' => $legacy_data['mrp'],
			'cost_price' => isset($legacy_data['cost_price']) ? $legacy_data['cost_price'] : 0,
			'gst' => $legacy_data['gst_percentage'],
			'gst_type' => isset($legacy_data['gst_type']) ? $legacy_data['gst_type'] : NULL,
			'isbn' => $legacy_data['isbn'],
			'hsn' => $legacy_data['hsn'],
			'sku' => $legacy_data['sku'],
			'product_code' => $legacy_data['product_code'],
			'pointers' => $legacy_data['pointers'],
			'quantity' => 0,
			'length' => $legacy_data['packaging_length'],
			'width' => $legacy_data['packaging_width'],
			'height' => $legacy_data['packaging_height'],
			'weight' => $legacy_data['packaging_weight'],
			'meta_title' => $legacy_data['meta_title'],
			'meta_keyword' => $legacy_data['meta_keywords'],
			'meta_description' => $legacy_data['meta_description'],
			'min_quantity' => $legacy_data['min_quantity'],
			'days_to_exchange' => isset($legacy_data['days_to_exchange']) ? $legacy_data['days_to_exchange'] : NULL,
			'is_individual' => !empty($legacy_data['is_individual']) ? 1 : 0,
			'is_set' => !empty($legacy_data['is_set']) ? 1 : 0,
			'show_on_website' => $show,
			'legacy_table' => 'erp_stationery',
			'legacy_id' => $stationery_id,
		);

		$this->Product_model->upsert_product_by_legacy('erp_stationery', $stationery_id, $vendor_id, $product_payload);
		$this->Product_model->sync_product_maps_from_legacy('erp_stationery', $stationery_id, $vendor_id);

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE)
		{
			throw new RuntimeException('Database error while saving stationery.');
		}

		return $is_update ? 'updated' : 'created';
	}

	/**
	 * Stream template file to browser.
	 */
	public function streamFile($path, $download_name)
	{
		if (!file_exists($path))
		{
			throw new RuntimeException('Template file not found.');
		}

		$this->sendDownloadHeaders($download_name, filesize($path));
		readfile($path);
		@unlink($path);
		exit;
	}

	/**
	 * Write spreadsheet directly to output (avoids temp-file + buffer issues).
	 */
	public function streamSpreadsheet(Spreadsheet $spreadsheet, $download_name)
	{
		$this->bootstrapSpreadsheet();
		$this->sendDownloadHeaders($download_name);

		$writer = new Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}

	protected function sendDownloadHeaders($download_name, $content_length = NULL)
	{
		while (ob_get_level() > 0)
		{
			ob_end_clean();
		}

		if (function_exists('ini_set'))
		{
			@ini_set('zlib.output_compression', 'Off');
		}

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . $download_name . '"');
		header('Cache-Control: max-age=0, no-cache, no-store, must-revalidate');
		header('Pragma: public');
		header('Expires: 0');
		if ($content_length !== NULL)
		{
			header('Content-Length: ' . (int) $content_length);
		}
	}

	protected function websiteColumnKeys($type)
	{
		$keys = array();
		foreach ($this->websiteHeaders($type) as $header)
		{
			$keys[] = $this->stripRequiredMarker($header);
		}
		return $keys;
	}

	protected function catalogTable($type)
	{
		if ($type === 'textbook')
		{
			return 'erp_textbooks';
		}
		if ($type === 'notebook')
		{
			return 'erp_notebooks';
		}
		if ($type === 'individual')
		{
			return 'erp_individual_products';
		}
		return 'erp_stationery';
	}

	protected function catalogSheetTitle($type)
	{
		if ($type === 'textbook')
		{
			return 'Textbooks';
		}
		if ($type === 'notebook')
		{
			return 'Notebooks';
		}
		if ($type === 'individual')
		{
			return 'Individual Products';
		}
		return 'Stationery';
	}

	protected function loadCatalogLookups($type, $vendor_id)
	{
		if ($type === 'textbook')
		{
			return $this->loadTextbookLookups($vendor_id);
		}
		if ($type === 'notebook')
		{
			return $this->loadNotebookLookups($vendor_id);
		}
		if ($type === 'individual')
		{
			return $this->loadIndividualLookups($vendor_id);
		}
		return $this->loadStationeryLookups($vendor_id);
	}

	protected function parseCatalogRow($type, array $raw, array &$lookups, $is_system, $dry_run)
	{
		if ($type === 'textbook')
		{
			return $this->validateAndParseTextbookRow($raw, $lookups, $is_system, $dry_run);
		}
		if ($type === 'notebook')
		{
			return $this->validateAndParseNotebookRow($raw, $lookups, $is_system, $dry_run);
		}
		if ($type === 'individual')
		{
			return $this->validateAndParseIndividualRow($raw, $lookups, $dry_run);
		}
		return $this->validateAndParseStationeryRow($raw, $lookups, $is_system, $dry_run);
	}

	protected function upsertCatalogRow($type, $vendor_id, array $parsed)
	{
		if ($type === 'textbook')
		{
			return $this->upsertTextbook($vendor_id, $parsed);
		}
		if ($type === 'notebook')
		{
			return $this->upsertNotebook($vendor_id, $parsed);
		}
		if ($type === 'individual')
		{
			return $this->upsertIndividual($vendor_id, $parsed);
		}
		return $this->upsertStationery($vendor_id, $parsed);
	}

	protected function previewValuesFromRaw(array $raw, array $columns)
	{
		$values = array();
		foreach ($columns as $column)
		{
			$values[$column] = isset($raw[$column]) ? (string) $raw[$column] : '';
		}
		if ($values['status'] === '')
		{
			$values['status'] = 'active';
		}
		return $values;
	}

	protected function parseCostPriceField(array $row)
	{
		$raw = $this->optionalField($row, 'cost_price');
		if ($raw === '')
		{
			return array('provided' => FALSE, 'value' => NULL);
		}
		if (!is_numeric($raw))
		{
			throw new RuntimeException('cost_price must be a number.');
		}
		return array('provided' => TRUE, 'value' => (float) $raw);
	}

	protected function resolvedCostPrice(array $parsed, $existing, $is_update)
	{
		if (!empty($parsed['cost_price_provided']))
		{
			return (float) $parsed['cost_price'];
		}
		if ($is_update && is_array($existing) && array_key_exists('cost_price', $existing) && $existing['cost_price'] !== NULL && $existing['cost_price'] !== '')
		{
			return (float) $existing['cost_price'];
		}
		return 0;
	}

	protected function attachWebsiteTemplateExtras(Spreadsheet $spreadsheet, $type, $vendor_id, $data_rows)
	{
		$sheet = $spreadsheet->getSheet(0);
		if ($type === 'textbook')
		{
			$refs = $this->addReferenceSheets($spreadsheet, $vendor_id, TRUE);
			$this->applyTextbookDropdowns($sheet, $refs, $data_rows);
		}
		elseif ($type === 'notebook')
		{
			$refs = $this->addReferenceSheets($spreadsheet, $vendor_id, FALSE);
			$this->applyNotebookDropdowns($sheet, $refs, $data_rows);
		}
		elseif ($type === 'individual')
		{
			$refs = $this->addIndividualReferenceSheets($spreadsheet, $vendor_id);
			$this->applyIndividualDropdowns($sheet, $refs, $data_rows);
		}
		else
		{
			$refs = $this->addStationeryReferenceSheets($spreadsheet, $vendor_id);
			$this->applyStationeryDropdowns($sheet, $refs, $data_rows);
		}
		$spreadsheet->setActiveSheetIndex(0);
	}

	protected function addIndividualReferenceSheets(Spreadsheet $spreadsheet, $vendor_id)
	{
		$options = $this->loadLookupOptionLists('individual', $vendor_id);
		$refs = array();
		$refs['Categories'] = $this->addNameSheet($spreadsheet, 'Categories', $options['categories']);
		$refs['Subcategories'] = $this->addNameSheet($spreadsheet, 'Subcategories', $options['subcategories']);
		return $refs;
	}

	protected function applyIndividualDropdowns($sheet, array $refSheets, $data_rows = NULL)
	{
		$cols = $this->headerColumnMap(self::INDIVIDUAL_HEADERS);
		$endRow = (($data_rows === NULL) ? self::TEMPLATE_DATA_ROWS : (int) $data_rows) + 1;
		if (isset($refSheets['Categories']))
		{
			$this->applyListValidation($sheet, $cols['category'], 2, $endRow, $this->sheetListFormula($refSheets['Categories']), FALSE, 'Category', 'Pick an existing parent category or type a new name. An existing name keeps its saved id. A new name is added on import.');
		}
		if (isset($refSheets['Subcategories']))
		{
			$this->applyListValidation($sheet, $cols['subcategory'], 2, $endRow, $this->sheetListFormula($refSheets['Subcategories']), FALSE, 'Subcategory', 'Pick an existing subcategory or type a new name. An existing name keeps its saved id. A new name is added on import.');
		}
		$this->applyListValidation($sheet, $cols['status'], 2, $endRow, '"active,inactive"', TRUE, 'Status', 'Product visibility status.');
	}

	protected function writeExportDataRow($sheet, array $headers, array $row, $excel_row)
	{
		$text_cols = array('isbn', 'sku', 'product_code', 'hsn', 'barcode');
		foreach ($headers as $i => $header)
		{
			$key = $this->stripRequiredMarker($header);
			$value = isset($row[$key]) ? $row[$key] : '';
			if ($value === NULL)
			{
				$value = '';
			}
			if (in_array($key, $text_cols, TRUE))
			{
				$sheet->setCellValueExplicitByColumnAndRow($i + 1, $excel_row, (string) $value, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
			}
			else
			{
				$sheet->setCellValueByColumnAndRow($i + 1, $excel_row, $value);
			}
		}
	}

	protected function exportCatalogRows($type, $vendor_id)
	{
		if ($type === 'textbook')
		{
			return $this->exportTextbookRows($vendor_id);
		}
		if ($type === 'notebook')
		{
			return $this->exportNotebookRows($vendor_id);
		}
		if ($type === 'individual')
		{
			return $this->exportIndividualRows($vendor_id);
		}
		return $this->exportStationeryRows($vendor_id);
	}

	protected function exportScalar($value)
	{
		if ($value === NULL)
		{
			return '';
		}
		return $value;
	}

	protected function loadMappingNames(array $ids, $map_table, $parent_col, $lookup_table, $lookup_fk, $name_col = 'name')
	{
		$out = array();
		if (empty($ids))
		{
			return $out;
		}
		$this->db->select('m.' . $parent_col . ' AS parent_id, l.' . $name_col . ' AS name');
		$this->db->from($map_table . ' m');
		$this->db->join($lookup_table . ' l', 'l.id = m.' . $lookup_fk, 'inner');
		$this->db->where_in('m.' . $parent_col, $ids);
		$this->db->order_by('l.' . $name_col, 'ASC');
		foreach ($this->db->get()->result_array() as $row)
		{
			$parent_id = (int) $row['parent_id'];
			$name = trim((string) $row['name']);
			if ($name === '')
			{
				continue;
			}
			if (!isset($out[$parent_id]))
			{
				$out[$parent_id] = array();
			}
			$out[$parent_id][] = $name;
		}
		return $out;
	}

	protected function joinedNames(array $map, $id)
	{
		$id = (int) $id;
		if (empty($map[$id]))
		{
			return '';
		}
		return implode(', ', $map[$id]);
	}

	protected function exportTextbookRows($vendor_id)
	{
		$this->load->helper('common');
		$this->db->select('t.*, p.name AS publisher_name, b.board_name');
		$this->db->from('erp_textbooks t');
		$this->db->join('erp_textbook_publishers p', 'p.id = t.publisher_id', 'left');
		$this->db->join('erp_school_boards b', 'b.id = t.board_id', 'left');
		$this->db->where('t.vendor_id', (int) $vendor_id);
		if (function_exists('catalog_not_deleted'))
		{
			catalog_not_deleted('erp_textbooks', 't');
		}
		$this->db->order_by('t.product_name', 'ASC');
		$products = $this->db->get()->result_array();
		$ids = array();
		foreach ($products as $product)
		{
			$ids[] = (int) $product['id'];
		}
		$grades = $this->loadMappingNames($ids, 'erp_textbook_grade_mapping', 'textbook_id', 'erp_textbook_grades', 'grade_id');
		$ages = $this->loadMappingNames($ids, 'erp_textbook_age_mapping', 'textbook_id', 'erp_textbook_ages', 'age_id');
		$subjects = $this->loadMappingNames($ids, 'erp_textbook_subject_mapping', 'textbook_id', 'erp_textbook_subjects', 'subject_id');
		$types = $this->loadMappingNames($ids, 'erp_textbook_type_mapping', 'textbook_id', 'erp_textbook_types', 'type_id');

		$rows = array();
		foreach ($products as $product)
		{
			$id = (int) $product['id'];
			$rows[] = array(
				'product_name' => $this->exportScalar($product['product_name']),
				'isbn' => $this->exportScalar($product['isbn']),
				'publisher' => $this->exportScalar(isset($product['publisher_name']) ? $product['publisher_name'] : ''),
				'board' => $this->exportScalar(isset($product['board_name']) ? $product['board_name'] : ''),
				'grade_age_type' => $this->exportScalar($product['grade_age_type']),
				'grades' => $this->joinedNames($grades, $id),
				'ages' => $this->joinedNames($ages, $id),
				'subjects' => $this->joinedNames($subjects, $id),
				'types' => $this->joinedNames($types, $id),
				'min_quantity' => $this->exportScalar($product['min_quantity']),
				'product_description' => $this->exportScalar($product['product_description']),
				'gst_percentage' => $this->exportScalar($product['gst_percentage']),
				'cost_price' => $this->exportScalar(isset($product['cost_price']) ? $product['cost_price'] : ''),
				'mrp' => $this->exportScalar($product['mrp']),
				'selling_price' => $this->exportScalar($product['selling_price']),
				'sku' => $this->exportScalar($product['sku']),
				'product_code' => $this->exportScalar($product['product_code']),
				'hsn' => $this->exportScalar($product['hsn']),
				'days_to_exchange' => $this->exportScalar($product['days_to_exchange']),
				'pointers' => $this->exportScalar($product['pointers']),
				'packaging_length' => $this->exportScalar($product['packaging_length']),
				'packaging_width' => $this->exportScalar($product['packaging_width']),
				'packaging_height' => $this->exportScalar($product['packaging_height']),
				'packaging_weight' => $this->exportScalar($product['packaging_weight']),
				'meta_title' => $this->exportScalar($product['meta_title']),
				'meta_keywords' => $this->exportScalar($product['meta_keywords']),
				'meta_description' => $this->exportScalar($product['meta_description']),
				'is_individual' => $this->exportScalar($product['is_individual']),
				'is_set' => $this->exportScalar($product['is_set']),
				'status' => $this->exportScalar($product['status']),
			);
		}
		return $rows;
	}

	protected function exportNotebookRows($vendor_id)
	{
		$this->load->helper('common');
		$this->db->select('n.*, p.name AS brand_name');
		$this->db->from('erp_notebooks n');
		$this->db->join('erp_textbook_publishers p', 'p.id = n.brand_id', 'left');
		$this->db->where('n.vendor_id', (int) $vendor_id);
		if (function_exists('catalog_not_deleted'))
		{
			catalog_not_deleted('erp_notebooks', 'n');
		}
		$this->db->order_by('n.product_name', 'ASC');
		$products = $this->db->get()->result_array();
		$ids = array();
		foreach ($products as $product)
		{
			$ids[] = (int) $product['id'];
		}
		$types = $this->loadMappingNames($ids, 'erp_notebook_type_mapping', 'notebook_id', 'erp_textbook_types', 'type_id');

		$rows = array();
		foreach ($products as $product)
		{
			$id = (int) $product['id'];
			$rows[] = array(
				'product_name' => $this->exportScalar($product['product_name']),
				'brand' => $this->exportScalar(isset($product['brand_name']) ? $product['brand_name'] : ''),
				'min_quantity' => $this->exportScalar($product['min_quantity']),
				'product_description' => $this->exportScalar($product['product_description']),
				'gst_percentage' => $this->exportScalar($product['gst_percentage']),
				'cost_price' => $this->exportScalar(isset($product['cost_price']) ? $product['cost_price'] : ''),
				'mrp' => $this->exportScalar($product['mrp']),
				'selling_price' => $this->exportScalar($product['selling_price']),
				'types' => $this->joinedNames($types, $id),
				'isbn' => $this->exportScalar($product['isbn']),
				'sku' => $this->exportScalar($product['sku']),
				'size' => $this->exportScalar($product['size']),
				'binding_type' => $this->exportScalar($product['binding_type']),
				'no_of_pages' => $this->exportScalar($product['no_of_pages']),
				'days_to_exchange' => $this->exportScalar($product['days_to_exchange']),
				'pointers' => $this->exportScalar($product['pointers']),
				'packaging_length' => $this->exportScalar($product['packaging_length']),
				'packaging_width' => $this->exportScalar($product['packaging_width']),
				'packaging_height' => $this->exportScalar($product['packaging_height']),
				'packaging_weight' => $this->exportScalar($product['packaging_weight']),
				'product_code' => $this->exportScalar($product['product_code']),
				'hsn' => $this->exportScalar($product['hsn']),
				'meta_title' => $this->exportScalar($product['meta_title']),
				'meta_keywords' => $this->exportScalar($product['meta_keywords']),
				'meta_description' => $this->exportScalar($product['meta_description']),
				'is_individual' => $this->exportScalar($product['is_individual']),
				'is_set' => $this->exportScalar($product['is_set']),
				'status' => $this->exportScalar($product['status']),
			);
		}
		return $rows;
	}

	protected function exportStationeryRows($vendor_id)
	{
		$this->load->helper('common');
		$this->db->select('s.*, c.name AS category_name, b.name AS brand_name, col.name AS colour_name');
		$this->db->from('erp_stationery s');
		$this->db->join('erp_stationery_categories c', 'c.id = s.category_id', 'left');
		$this->db->join('erp_stationery_brands b', 'b.id = s.brand_id', 'left');
		$this->db->join('erp_stationery_colours col', 'col.id = s.colour_id', 'left');
		$this->db->where('s.vendor_id', (int) $vendor_id);
		if (function_exists('catalog_not_deleted'))
		{
			catalog_not_deleted('erp_stationery', 's');
		}
		$this->db->order_by('s.product_name', 'ASC');
		$products = $this->db->get()->result_array();

		$rows = array();
		foreach ($products as $product)
		{
			$rows[] = array(
				'category' => $this->exportScalar(isset($product['category_name']) ? $product['category_name'] : ''),
				'product_name' => $this->exportScalar($product['product_name']),
				'brand' => $this->exportScalar(isset($product['brand_name']) ? $product['brand_name'] : ''),
				'colour' => $this->exportScalar(isset($product['colour_name']) ? $product['colour_name'] : ''),
				'min_quantity' => $this->exportScalar($product['min_quantity']),
				'product_description' => $this->exportScalar($product['product_description']),
				'gst_percentage' => $this->exportScalar($product['gst_percentage']),
				'cost_price' => $this->exportScalar(isset($product['cost_price']) ? $product['cost_price'] : ''),
				'mrp' => $this->exportScalar($product['mrp']),
				'selling_price' => $this->exportScalar($product['selling_price']),
				'isbn' => $this->exportScalar($product['isbn']),
				'sku' => $this->exportScalar($product['sku']),
				'product_code' => $this->exportScalar($product['product_code']),
				'days_to_exchange' => $this->exportScalar($product['days_to_exchange']),
				'pointers' => $this->exportScalar($product['pointers']),
				'packaging_length' => $this->exportScalar($product['packaging_length']),
				'packaging_width' => $this->exportScalar($product['packaging_width']),
				'packaging_height' => $this->exportScalar($product['packaging_height']),
				'packaging_weight' => $this->exportScalar($product['packaging_weight']),
				'gst_type' => $this->exportScalar($product['gst_type']),
				'hsn' => $this->exportScalar($product['hsn']),
				'meta_title' => $this->exportScalar($product['meta_title']),
				'meta_keywords' => $this->exportScalar($product['meta_keywords']),
				'meta_description' => $this->exportScalar($product['meta_description']),
				'is_individual' => $this->exportScalar($product['is_individual']),
				'is_set' => $this->exportScalar($product['is_set']),
				'status' => $this->exportScalar($product['status']),
			);
		}
		return $rows;
	}

	protected function exportIndividualRows($vendor_id)
	{
		$this->load->helper('common');
		$this->db->from('erp_individual_products');
		$this->db->where('vendor_id', (int) $vendor_id);
		if (function_exists('catalog_not_deleted'))
		{
			catalog_not_deleted('erp_individual_products');
		}
		$this->db->order_by('product_name', 'ASC');
		$products = $this->db->get()->result_array();
		$ids = array();
		foreach ($products as $product)
		{
			$ids[] = (int) $product['id'];
		}
		$category_map = $this->loadIndividualCategoryNames($ids);

		$rows = array();
		foreach ($products as $product)
		{
			$id = (int) $product['id'];
			$cats = isset($category_map[$id]) ? $category_map[$id] : array('category' => '', 'subcategory' => '');
			$rows[] = array(
				'category' => $cats['category'],
				'subcategory' => $cats['subcategory'],
				'product_name' => $this->exportScalar($product['product_name']),
				'display_name' => $this->exportScalar($product['display_name']),
				'isbn' => $this->exportScalar($product['isbn']),
				'barcode' => $this->exportScalar($product['barcode']),
				'sku' => $this->exportScalar($product['sku']),
				'min_quantity' => $this->exportScalar($product['min_quantity']),
				'days_to_exchange' => $this->exportScalar($product['days_to_exchange']),
				'product_origin' => $this->exportScalar($product['product_origin']),
				'product_description' => $this->exportScalar($product['product_description']),
				'packaging_length' => $this->exportScalar($product['packaging_length']),
				'packaging_width' => $this->exportScalar($product['packaging_width']),
				'packaging_height' => $this->exportScalar($product['packaging_height']),
				'packaging_weight' => $this->exportScalar($product['packaging_weight']),
				'gst_percentage' => $this->exportScalar($product['gst_percentage']),
				'hsn' => $this->exportScalar($product['hsn']),
				'cost_price' => $this->exportScalar($product['cost_price']),
				'mrp' => $this->exportScalar($product['mrp']),
				'selling_price' => $this->exportScalar($product['selling_price']),
				'meta_title' => $this->exportScalar($product['meta_title']),
				'meta_keywords' => $this->exportScalar($product['meta_keywords']),
				'meta_description' => $this->exportScalar($product['meta_description']),
				'status' => $this->exportScalar($product['status']),
			);
		}
		return $rows;
	}

	protected function loadIndividualCategoryNames(array $ids)
	{
		$out = array();
		if (empty($ids))
		{
			return $out;
		}
		$this->db->select('m.product_id, c.name, c.parent_id');
		$this->db->from('erp_individual_product_category_mapping m');
		$this->db->join('erp_individual_product_categories c', 'c.id = m.category_id', 'inner');
		$this->db->where_in('m.product_id', $ids);
		foreach ($this->db->get()->result_array() as $row)
		{
			$product_id = (int) $row['product_id'];
			if (!isset($out[$product_id]))
			{
				$out[$product_id] = array('category' => '', 'subcategory' => '');
			}
			$name = trim((string) $row['name']);
			if (empty($row['parent_id']))
			{
				$out[$product_id]['category'] = $name;
			}
			else
			{
				$out[$product_id]['subcategory'] = $name;
			}
		}
		return $out;
	}

	protected function loadIndividualLookups($vendor_id)
	{
		$lookups = array(
			'vendor_id' => (int) $vendor_id,
			'categories' => array(),
			'subcategories' => array(),
			'subcategory_names' => array(),
			'active_parent_count' => 0,
			'pending_parents' => array(),
		);
		$this->db->select('id, name, parent_id, status');
		$this->db->from('erp_individual_product_categories');
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->order_by('status', 'DESC');
		$this->db->order_by('id', 'ASC');
		$category_active = array();
		$sub_active = array();
		foreach ($this->db->get()->result_array() as $row)
		{
			$key = $this->normalizeLookupName($row['name']);
			if ($key === '')
			{
				continue;
			}
			$is_active = (isset($row['status']) && $row['status'] === 'active');
			if (empty($row['parent_id']))
			{
				if (!isset($lookups['categories'][$key]) || ($is_active && empty($category_active[$key])))
				{
					$lookups['categories'][$key] = (int) $row['id'];
					$category_active[$key] = $is_active;
				}
				if ($is_active)
				{
					$lookups['active_parent_count']++;
				}
			}
			else
			{
				$parent_id = (int) $row['parent_id'];
				$sub_key = $parent_id . '|' . $key;
				if (!isset($lookups['subcategories'][$sub_key]) || ($is_active && empty($sub_active[$sub_key])))
				{
					$lookups['subcategories'][$sub_key] = (int) $row['id'];
					$sub_active[$sub_key] = $is_active;
				}
				$lookups['subcategory_names'][$key] = TRUE;
			}
		}
		return $lookups;
	}

	protected function validateAndParseIndividualRow(array $row, array &$lookups, $dry_run = FALSE)
	{
		$vendor_id = isset($lookups['vendor_id']) ? (int) $lookups['vendor_id'] : 0;
		$category_name = $this->requireField($row, 'category', 'category');
		$category_key = $this->normalizeLookupName($category_name);
		$category_id = 0;
		if (!empty($lookups['categories'][$category_key]))
		{
			$category_id = (int) $lookups['categories'][$category_key];
		}
		elseif ($dry_run)
		{
			$this->rememberPendingIndividualParent($lookups, $category_key, $category_name);
			$category_id = 0;
		}
		else
		{
			$category_id = $this->createIndividualParentCategory($lookups, $vendor_id, $category_name, $category_key);
		}

		$subcategory_name = $this->requireField($row, 'subcategory', 'subcategory');
		$sub_key = $category_id . '|' . $this->normalizeLookupName($subcategory_name);
		$subcategory_id = 0;
		if ($category_id > 0 && !empty($lookups['subcategories'][$sub_key]))
		{
			$subcategory_id = (int) $lookups['subcategories'][$sub_key];
		}
		elseif ($dry_run)
		{
			$subcategory_id = 0;
		}
		else
		{
			$this->load->model('Individual_product_model');
			$created = $this->Individual_product_model->createCategory(array(
				'vendor_id' => $vendor_id,
				'parent_id' => $category_id,
				'name' => $subcategory_name,
				'status' => 'active',
			));
			if (!$created)
			{
				throw new RuntimeException('Failed to create subcategory "' . $subcategory_name . '".');
			}
			$subcategory_id = (int) $created;
			$lookups['subcategories'][$sub_key] = $subcategory_id;
			$lookups['subcategory_names'][$this->normalizeLookupName($subcategory_name)] = TRUE;
		}

		$product_name = $this->requireField($row, 'product_name', 'product_name');
		$isbn = $this->requireField($row, 'isbn', 'isbn');
		$min_quantity = (int) $this->requireField($row, 'min_quantity', 'min_quantity');
		if ($min_quantity < 1)
		{
			throw new RuntimeException('min_quantity must be at least 1.');
		}
		$product_origin = $this->requireField($row, 'product_origin', 'product_origin');
		$product_description = $this->requireField($row, 'product_description', 'product_description');
		$gst_percentage = (float) $this->requireField($row, 'gst_percentage', 'gst_percentage');
		$mrp = (float) $this->requireField($row, 'mrp', 'mrp');
		$selling_price = (float) $this->requireField($row, 'selling_price', 'selling_price');
		if ($mrp < $selling_price)
		{
			throw new RuntimeException('MRP must be greater than or equal to selling_price.');
		}
		$cost = $this->parseCostPriceField($row);
		$sku = $this->nullable($this->optionalField($row, 'sku'));

		return array(
			'is_system' => 0,
			'cost_price_provided' => $cost['provided'],
			'cost_price' => $cost['value'],
			'category_id' => $category_id,
			'subcategory_id' => $subcategory_id,
			'product_name' => $product_name,
			'display_name' => $this->nullable($this->optionalField($row, 'display_name')),
			'isbn' => $isbn,
			'barcode' => $this->nullable($this->optionalField($row, 'barcode')),
			'sku' => $sku,
			'min_quantity' => $min_quantity,
			'days_to_exchange' => $this->nullableInt($this->optionalField($row, 'days_to_exchange')),
			'product_origin' => $product_origin,
			'product_description' => $product_description,
			'packaging_length' => $this->nullableFloat($this->optionalField($row, 'packaging_length')),
			'packaging_width' => $this->nullableFloat($this->optionalField($row, 'packaging_width')),
			'packaging_height' => $this->nullableFloat($this->optionalField($row, 'packaging_height')),
			'packaging_weight' => $this->nullableFloat($this->optionalField($row, 'packaging_weight')),
			'gst_percentage' => $gst_percentage,
			'hsn' => $this->nullable($this->optionalField($row, 'hsn')),
			'mrp' => $mrp,
			'selling_price' => $selling_price,
			'meta_title' => $this->nullable($this->optionalField($row, 'meta_title')),
			'meta_keywords' => $this->nullable($this->optionalField($row, 'meta_keywords')),
			'meta_description' => $this->nullable($this->optionalField($row, 'meta_description')),
			'status' => $this->parseStatus($this->optionalField($row, 'status')),
			'show_on_website' => 1,
		);
	}

	protected function rememberPendingIndividualParent(array &$lookups, $category_key, $category_name)
	{
		if ($category_key === '' || !empty($lookups['pending_parents'][$category_key]))
		{
			return;
		}
		$used = (int) $lookups['active_parent_count'] + count($lookups['pending_parents']);
		if ($used >= 3)
		{
			throw new RuntimeException('category "' . $category_name . '" cannot be added. A vendor can have at most 3 parent categories.');
		}
		$lookups['pending_parents'][$category_key] = TRUE;
	}

	protected function createIndividualParentCategory(array &$lookups, $vendor_id, $category_name, $category_key)
	{
		$this->load->model('Individual_product_model');
		if ($this->Individual_product_model->countParentCategories((int) $vendor_id) >= 3)
		{
			throw new RuntimeException('category "' . $category_name . '" cannot be added. A vendor can have at most 3 parent categories.');
		}
		$created = $this->Individual_product_model->createCategory(array(
			'vendor_id' => (int) $vendor_id,
			'parent_id' => NULL,
			'name' => $category_name,
			'status' => 'active',
		));
		if (!$created)
		{
			throw new RuntimeException('Failed to create category "' . $category_name . '".');
		}
		$lookups['categories'][$category_key] = (int) $created;
		$lookups['active_parent_count'] = (int) $lookups['active_parent_count'] + 1;
		unset($lookups['pending_parents'][$category_key]);
		return (int) $created;
	}

	protected function upsertIndividual($vendor_id, array $parsed)
	{
		$this->load->model('Individual_product_model');
		$this->load->model('Product_model');
		$this->Product_model->ensure_cost_price_columns();

		$this->db->trans_start();
		$existing = $this->findExistingLegacyRow('erp_individual_products', $vendor_id, $parsed['isbn']);
		$is_update = !empty($existing);
		$product_id = $is_update ? (int) $existing['id'] : 0;

		if (!empty($parsed['sku']) && $this->Individual_product_model->checkSkuExists($parsed['sku'], $vendor_id, $is_update ? $product_id : NULL))
		{
			$this->db->trans_complete();
			throw new RuntimeException('SKU "' . $parsed['sku'] . '" already exists.');
		}

		$legacy_data = array(
			'product_name' => $parsed['product_name'],
			'display_name' => $parsed['display_name'],
			'isbn' => $parsed['isbn'],
			'barcode' => $parsed['barcode'],
			'sku' => $parsed['sku'],
			'min_quantity' => $parsed['min_quantity'],
			'days_to_exchange' => $parsed['days_to_exchange'],
			'product_origin' => $parsed['product_origin'],
			'product_description' => $parsed['product_description'],
			'packaging_length' => $parsed['packaging_length'],
			'packaging_width' => $parsed['packaging_width'],
			'packaging_height' => $parsed['packaging_height'],
			'packaging_weight' => $parsed['packaging_weight'],
			'gst_percentage' => $parsed['gst_percentage'],
			'hsn' => $parsed['hsn'],
			'cost_price' => $this->resolvedCostPrice($parsed, $existing, $is_update),
			'mrp' => $parsed['mrp'],
			'selling_price' => $parsed['selling_price'],
			'meta_title' => $parsed['meta_title'],
			'meta_keywords' => $parsed['meta_keywords'],
			'meta_description' => $parsed['meta_description'],
			'status' => $parsed['status'],
		);

		if ($is_update)
		{
			$this->Individual_product_model->updateProduct($product_id, $legacy_data);
			$this->db->where('product_id', $product_id);
			$this->db->delete('erp_individual_product_category_mapping');
		}
		else
		{
			$legacy_data['vendor_id'] = (int) $vendor_id;
			$legacy_data['variation_type'] = 'none';
			$product_id = (int) $this->Individual_product_model->createProduct($legacy_data);
		}

		if ($product_id <= 0)
		{
			$this->db->trans_complete();
			throw new RuntimeException('Failed to save individual product.');
		}

		$category_ids = array();
		if (!empty($parsed['category_id']))
		{
			$category_ids[] = (int) $parsed['category_id'];
		}
		if (!empty($parsed['subcategory_id']))
		{
			$category_ids[] = (int) $parsed['subcategory_id'];
		}
		if (!empty($category_ids))
		{
			$this->Individual_product_model->addProductCategories($product_id, $category_ids);
		}

		$payload = array(
			'vendor_id' => (int) $vendor_id,
			'category_id' => NULL,
			'type' => 'individual',
			'product_name' => $legacy_data['product_name'],
			'description' => $legacy_data['product_description'],
			'status' => $this->Product_model->normalize_product_status($legacy_data['status']),
			'selling_price' => $legacy_data['selling_price'],
			'product_mrp' => $legacy_data['mrp'],
			'cost_price' => $legacy_data['cost_price'],
			'gst' => $legacy_data['gst_percentage'],
			'isbn' => $legacy_data['isbn'],
			'hsn' => $legacy_data['hsn'],
			'sku' => $legacy_data['sku'],
			'barcode' => $legacy_data['barcode'],
			'quantity' => 0,
			'length' => $legacy_data['packaging_length'],
			'width' => $legacy_data['packaging_width'],
			'height' => $legacy_data['packaging_height'],
			'weight' => $legacy_data['packaging_weight'],
			'meta_title' => $legacy_data['meta_title'],
			'meta_keyword' => $legacy_data['meta_keywords'],
			'meta_description' => $legacy_data['meta_description'],
			'min_quantity' => $legacy_data['min_quantity'],
			'days_to_exchange' => $legacy_data['days_to_exchange'],
			'product_origin' => $legacy_data['product_origin'],
			'is_individual' => 1,
			'is_set' => 0,
			'show_on_website' => 1,
			'legacy_table' => 'erp_individual_products',
			'legacy_id' => $product_id,
		);
		$this->Product_model->upsert_product_by_legacy('erp_individual_products', $product_id, $vendor_id, $payload);
		$this->Product_model->sync_product_maps_from_legacy('erp_individual_products', $product_id, $vendor_id);

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE)
		{
			throw new RuntimeException('Database error while saving individual product.');
		}

		return $is_update ? 'updated' : 'created';
	}
}
