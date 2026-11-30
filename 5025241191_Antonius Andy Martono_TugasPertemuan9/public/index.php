<?php

define('ENVIRONMENT', 'production');
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
ini_set('display_errors', '0');

define('SELF', 'index.php');
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
define('APPPATH', dirname(__DIR__) . '/application/');
define('VIEWPATH', APPPATH . 'views/');
define('BASEPATH', dirname(__DIR__) . '/vendor/codeigniter/framework/system/');
define('SYSDIR', 'system');

if (!is_file(BASEPATH . 'core/CodeIgniter.php')) {
    http_response_code(503);
    exit('Jalankan composer install dari folder proyek.');
}

require BASEPATH . 'core/CodeIgniter.php';