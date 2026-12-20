<?php

function loadLocalEnv($path)
{
	if (!is_file($path)) {
		return;
	}

	foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
		$line = trim($line);
		if ($line === '' || str_starts_with($line, '#')) {
			continue;
		}

		[$key, $value] = array_pad(explode('=', $line, 2), 2, '');
		$key = trim($key);
		$value = trim($value);
		if ($key !== '' && !array_key_exists($key, $_ENV)) {
			$_ENV[$key] = $value;
			putenv($key . '=' . $value);
		}
	}
}

loadLocalEnv(dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env');

// Detect environment based on server name or IP
$serverHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '';

// You can also check against IPs like 127.0.0.1 or localhost explicitly
if ($serverHost === 'localhost' || $serverHost === '127.0.0.1' || $serverHost === 'smilodata.local') {
    // Local environment
    define("SITE_NAME", 'http://smilodata.local/');
    define("SITE_URL", 'http://smilodata.local/');

	$host = 'localhost';
	$db   = 'dbr_smilo_2025';
	$user = 'root';
	$pass = '';
	$charset = 'utf8mb4';


} else {
    // Production/live environment
    define("SITE_NAME", 'http://smilodata.com/');
    define("SITE_URL", 'http://smilodata.com/');

	$host = getenv('DB_HOST') ?: 'localhost';
	$db   = getenv('DB_NAME') ?: '';
	$user = getenv('DB_USER') ?: '';
	$pass = getenv('DB_PASS') ?: '';
	$charset = 'utf8mb4';


}

define("ASSET_URL", SITE_URL . 'assets/');

?>