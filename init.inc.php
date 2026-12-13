<?php

namespace EasyMalt;

use Delight\Cookie\Cookie;

require_once 'vendor/autoload.php';
require_once 'functions.inc.php';
require_once __DIR__.'/views/render.inc.php';

// Connect to DB ASAP, since it's where we'll save PHP errors
try {
    DB::connect();
} catch (\Exception $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    die("Can't connect to the database. Please try again later.");
}

ini_set('error_reporting', E_ALL);

session_start();

if (isset($_POST['ECK1C'])) {
    $_COOKIE['ECK1C'] = $_POST['ECK1C'];
    Cookie::setcookie('ECK1C', $_POST['ECK1C'], time() + 365*24*60*60, '/', NULL, TRUE, TRUE);
}

if (isset($_GET['dark'])) {
    $_COOKIE['is_dark'] = $_GET['dark'];
}
$is_dark = (Cookie::get('is_dark', '0') === '1');
Cookie::setcookie('is_dark', $is_dark ? '1' : '0', time() + 365*24*60*60, '/');
$GLOBALS['is_dark'] = $is_dark;

if (!empty(session_save_path()) && !is_writable(session_save_path())) {
    $warning = 'Warning: Session path "' . session_save_path() . '" is not writable for PHP!';
    echo ($response_is_html ?? true) ? '<div style="color:red">' . he($warning) . '</div>' : $warning . "\n";
}
