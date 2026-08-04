<?php
define('DEBUG_MODE', false);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
    ini_set('error_log', '/home2/glafrique/public_html/php_errors.log');
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>