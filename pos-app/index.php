<?php
/**
 * /pos-app is a real folder so sw.js can be served as a file.
 * Without this index, iPhone opens /pos-app/ and the server returns Forbidden.
 * Hand the request to the main app as the POS home.
 */
$root = dirname(__DIR__);
$script = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', (string)$_SERVER['SCRIPT_NAME']) : '';
$front = preg_replace('#/pos-app/index\.php$#', '/index.php', $script);
if (!is_string($front) || $front === '' || $front === $script) {
	$front = '/index.php';
}
$_SERVER['SCRIPT_NAME'] = $front;
$_SERVER['SCRIPT_FILENAME'] = $root . DIRECTORY_SEPARATOR . 'index.php';
$_SERVER['PHP_SELF'] = $front;

$uri = isset($_SERVER['REQUEST_URI']) ? (string)$_SERVER['REQUEST_URI'] : '/pos-app';
$path = parse_url($uri, PHP_URL_PATH);
$query = parse_url($uri, PHP_URL_QUERY);
if (!is_string($path) || $path === '') {
	$path = '/pos-app';
}
$path = preg_replace('#/index\.php$#', '', $path);
$path = rtrim($path, '/');
if ($path === '') {
	$path = '/pos-app';
}
$_SERVER['REQUEST_URI'] = $path . (is_string($query) && $query !== '' ? '?' . $query : '');
$_SERVER['QUERY_STRING'] = is_string($query) ? $query : '';

chdir($root);
require $root . DIRECTORY_SEPARATOR . 'index.php';
