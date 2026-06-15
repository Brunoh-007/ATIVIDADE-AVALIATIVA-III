<?php
session_start();


require_once __DIR__ . '/config/database.php';

$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);


$script_name = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
if (strpos($url, $script_name) === 0) {
    $url = substr($url, strlen($script_name));
}
if (empty($url)) {
    $url = '/';
}

require_once __DIR__ . '/routes/web.php';

