<?php

// Detect environment based on HTTP_HOST
if (isset($_SERVER['HTTP_HOST']) && ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === 'smilodata.local')) {
    define('WS_URL', 'http://smilodata.local/workshop/');
} else {
    define('WS_URL', 'https://smilodata.com/workshop/');
}

// Define assets path
define('WS_ASSETS', WS_URL . 'assets');

?>