<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require dirname(APPPATH) . '/vendor/codeigniter/framework/application/config/config.php';

$config['base_url'] = getenv('PBKK_BASE_URL') ?: 'http://localhost:8000/';
$config['enable_hooks'] = false;
$config['csrf_protection'] = true;
$config['charset'] = 'UTF-8';