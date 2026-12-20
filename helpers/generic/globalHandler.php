<?php
if (!ob_start("ob_gzhandler")) ob_start();

function getGlobals()
{
	read_env_file();
	date_default_timezone_set((defined("TIMEZONE") ? TIMEZONE : 'UTC'));

	if (!defined('CURR_DATE'))
	{
		define("CURR_DATE", date('Y-m-d'));
	}
	if (!defined('CURR_TIME'))
	{
		define("CURR_TIME", date('Y-m-d H:i:s'));
	}
	if (!defined('CURR_TIMESTAMP'))
	{
		define("CURR_TIMESTAMP", time());
	}
	if (!defined('CURR_MICROTIME'))
	{
		define("CURR_MICROTIME", microtime(true));
	}
	if (!defined('ROOT_DIR'))
	{
		define("ROOT_DIR", $_SERVER['DOCUMENT_ROOT']);
	}

	// Using a common variable for the scheme
	$scheme = "http" . (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https' ? "s" : "");

	if (isset($_SERVER['HTTP_CF_VISITOR']))
	{
		$a = json_decode(@$_SERVER['HTTP_CF_VISITOR'], true);
		$scheme = @$a['scheme'] == 'https' ? "https" : "http";
	}

	define("HOSTPREFIX", $scheme . "://");

	// Parsing the HTTP_HOST and defining SITE_HOST and SITE_NAME
	$domain = parse_url(@$_SERVER['HTTP_HOST'], PHP_URL_HOST);
	if (preg_match('/(?P<domain>[a-z0-9][a-z0-9\-]{1,63}\.[a-z\.]{2,6})$/i', $domain, $regs))
	{
		$tld = $regs['domain'];
	}
	else
	{
		$tld = '';
	}
	define("SITE_HOST", $tld);
	$host = strtolower((string)($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost'));
	$host = explode(':', $host, 2)[0];
	$scriptName = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));
	$appDirectory = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

	if ($host === 'smilodata.local') {
		$appDirectory = '';
	} elseif ($host !== 'localhost' && $host !== '127.0.0.1') {
		$appDirectory = '';
	} elseif ($appDirectory === '.' || $appDirectory === '') {
		$appDirectory = '';
	}

	$baseUrl = HOSTPREFIX . $host . ($appDirectory === '' ? '/' : $appDirectory . '/');

	define("SITE_NAME", ucfirst($host));
	define("SITE_URL", $baseUrl);
	define("FULL_URL", HOSTPREFIX . @$_SERVER['HTTP_HOST'] . @$_SERVER['REQUEST_URI']);

	define("SITE_MAIL", "noreply@" . @$_SERVER['HTTP_HOST']);
	define("CONTACT_MAIL", "admin@" . @$_SERVER['HTTP_HOST']);

	$a = parse_url(FULL_URL);
	define("URL_NOQUERY", HOSTPREFIX . @$_SERVER['HTTP_HOST'] . @$a['path']);

	if (isset($_SERVER["HTTP_CF_CONNECTING_IP"]))
	{
		$_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
	}
}

function is_xampp($domain)
{
	$exp = explode(",", $domain);
	$flag = 0;

	if (count($exp) > 0)
	{
		foreach ($exp as $entry)
		{
			// Trim whitespace and check for non-empty entry
			$entry = trim($entry);
			if (strlen($entry) > 1 && preg_match("#" . preg_quote($entry, '#') . "#is", @$_SERVER['SERVER_NAME'], $match))
			{
				$flag = 1;
				break; // Exit loop early if a match is found
			}
		}
	}

	define("XAMPP", (int)$flag); // Cast flag to int for clarity
}

function displayErrors($excludeIps = '')
{
	if (@XAMPP == 1)
	{ // Ignore from XAMPP
		define("ERRORDISPLAY", 1);
		error_reporting(E_ALL);
	}
	else
	{
		// Trim excludeIps and handle as an array
		$excludeIps = trim($excludeIps);
		if ($excludeIps && preg_match("#" . $excludeIps . "#is", @$_SERVER['REMOTE_ADDR']))
		{
			define("ERRORDISPLAY", 1);
			error_reporting(E_ALL);
		}
		else
		{
			define("ERRORDISPLAY", 0);
			error_reporting(0);
		}
	}
}

function read_env_file($file = ".env")
{
	$myroot = @$_SERVER['DOCUMENT_ROOT'];
	$envfile = $myroot . "/" . $file; // Removed unnecessary @

	if (file_exists($envfile))
	{
		$listarray = file($envfile);

		if (is_array($listarray) && count($listarray) > 0)
		{
			$arr = [];
			foreach ($listarray as $entry)
			{
				$a = explode("=", $entry, 2); // Limit to 2 to handle values with '='
				$key = strtoupper(trim($a[0] ?? '')); // Use null coalescing operator
				$val = trim($a[1] ?? '');

				if (strlen($key) > 0)
				{
					$arr[$key] = $GLOBALS['env'][$key] = $val;
					if (!defined($key))
					{
						define($key, $val);
					}
				}
			}
			return $arr;
		}
	}

	return 0; // Moved outside the else
}

function write_env_file($listarray = [], $file = ".env")
{
	$myroot = @$_SERVER['DOCUMENT_ROOT'];
	$envfile = $myroot . "/" . $file;
	file_put_contents($envfile, ''); // Clear the file content

	if (file_exists($envfile))
	{
		if (is_array($listarray) && count($listarray) > 0)
		{
			foreach ($listarray as $key => $val)
			{
				$key = trim($key); // Removed unnecessary @
				$val = trim($val); // Removed unnecessary @

				if (strlen($key) > 0)
				{
					$line = strtoupper($key) . "=" . $val;
					file_put_contents($envfile, $line . "\n", FILE_APPEND);
				}
			}
			return $listarray; // Return the original array for consistency
		}
	}
	else
	{
		apiexit(0, null, "Could not write ENV File");
	}
}

function write_json_file($data, $file = "web.json")
{
	$json_data = json_encode(@$data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

	if ($json_data === false)
	{
		echo ("Error encoding data to JSON: " . json_last_error_msg());
	}

	$myroot = @$_SERVER['DOCUMENT_ROOT'];
	$filepath = $myroot . "/jdata/";
	@mkdir($filepath);
	$filepath = $filepath . $file;
	if (file_put_contents($filepath, $json_data) === false)
	{
		echo ("Error writing to file: $filepath");
		return null;
	}
	//echo "JSON data successfully written to $filepath";
	return true;
}

function read_json_file($file)
{
	$filepath = @$_SERVER['DOCUMENT_ROOT'] . "/jdata/" . $file;

	if (!file_exists($filepath))
	{
		echo "File does not exist: $filepath";
		die();
	}
	$file_contents = file_get_contents($filepath);

	$data = json_decode($file_contents, true);

	if ($data === null && json_last_error() !== JSON_ERROR_NONE)
	{
		echo "Error decoding JSON from file: " . $file . ":" . json_last_error_msg();
		die();
	}

	return $data;
}

function trackreff_cookie()
{
	$cookieNames = ['refid', 'refamid', 'hid', 'oid', 'pid', 'campid', 'zoneid'];

	foreach ($cookieNames as $name)
	{
		set_tracking_cookie($name);
	}
}

function set_tracking_cookie($name = 'refid', $val = '')
{
	if (isset($_REQUEST[$name]) && strlen(trim($_REQUEST[$name])) > 0)
	{
		$GLOBALS[$name] = trim($_REQUEST[$name]);
		$cookval = trim($_REQUEST[$name]);
		setcookie($name, $cookval, time() + 3600000, '/');
	}

	if (strlen($val) > 0)
	{
		setcookie($name, $val, time() + 3600000, '/');
	}
}

function extract_tracking_cookie($name = 'refid')
{
	if (isset($GLOBALS[$name]) && strlen(trim($GLOBALS[$name])) > 0)
	{
		return trim($GLOBALS[$name]);
	}
	elseif (isset($_COOKIE[$name]))
	{
		return $_COOKIE[$name]; // No need for @, handle undefined keys gracefully
	}

	return ''; // Default return if no value found
}

function handle_language()
{
	//print_array($_COOKIE);
	if (isset($_COOKIE['lang']) and (strlen($_COOKIE['lang']) > 1))
	{
		$lang = @$_COOKIE['lang'];
	}
	elseif (isset($GLOBALS['network']['settings']['country']) and (strlen(@$GLOBALS['network']['settings']['country']) > 1))
	{
		$lang = @$GLOBALS['network']['settings']['country'];
	}
	else
	{
		$lang = "us";
	}

	if (!defined('LANG'))
	{
		define("LANG", $lang);
	}
	// echo "lang is " . LANG;
	// exit;
}

function save_static_page()
{
	if (@$GLOBALS['user']['uid'])
	{
		return false;
	}
	//echo 'Inside save_static_page';
	$pageContent = ob_get_contents();
	//ob_end_clean();
	$filePath = urlToFilename($_SERVER['REQUEST_URI']);


	// Check if the file exists and if the last modified time is more than 5 minutes ago
	if (file_exists($filePath))
	{
		$lastModifiedTime = filemtime($filePath);
		$currentTime = time();

		// If the file was modified within the last 5 minutes, skip saving
		if (($currentTime - $lastModifiedTime) < 300)
		{
			echo '<!--File was modified within the last 5 minutes.-->';
			exit;
		}
	}

	try
	{
		// Ensure the directory exists
		$directoryPath = dirname($filePath);
		if (!is_dir($directoryPath) && !mkdir($directoryPath, 0777, true))
		{
			echo '<!-- Failed to create directory:-->';
		}

		// Save the file
		if (file_put_contents($filePath, $pageContent) === false)
		{
			echo '<!-- Failed to save the file -->';
		}
		echo '<!-- File Saved -->';
	}
	catch (Exception $e)
	{
		echo '<!-- Failed to save the file -->';
	}
	ob_end_flush();
}
function urlToFilename($url, $baseDir = '/static_files')
{
	$parsedUrl = parse_url($url);
	$path = trim($parsedUrl['path'], '/');

	if ($path === '')
	{
		$folder = ''; // No folder for homepage
		$fileName = 'index.html'; // Default file name for homepage
	}
	else
	{
		$pathParts = explode('/', $path);
		$folder = $pathParts[0] ?? 'unknown';
		$fileName = implode('_', array_slice($pathParts, 1)) . '.html';
	}

	$directory = rtrim($baseDir, '/') . ($folder ? '/' . $folder : '');
	$fullPath = $directory . '/' . $fileName;

	return $_SERVER['DOCUMENT_ROOT'] . $fullPath;
}

function is_bot()
{
	// If the user is logged in, assume it's not a bot
	if (@$GLOBALS['user']['uid'])
	{
		return false;
	}

	// Check if the User-Agent header exists
	if (isset($_SERVER['HTTP_USER_AGENT']))
	{
		$userAgent = strtolower($_SERVER['HTTP_USER_AGENT']); // Convert to lowercase for case-insensitive comparison

		// List of common bot indicators
		$botPatterns = '/bot|crawler|spider|slurp|mediapartners|headlesschrome|opensiteexplorer|Go-http-client|externalagent|scrapy|GoogleOther|python/i';

		// Check if User-Agent matches any bot pattern
		if (preg_match($botPatterns, $userAgent))
		{
			return true;
		}
	}

	// Optionally allow test override via a request parameter
	if (isset($_REQUEST['testbot']) && $_REQUEST['testbot'] == 1)
	{
		return true;
	}

	return false; // Default to not a bot
}
