<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'biodata';
$route['404_override'] = '';
$route['translate_uri_dashes'] = false;
$route['siakad'] = 'siakad/index';
$route['siakad/tambah']['post'] = 'siakad/tambah';
$route['siakad/ubah/(:num)']['post'] = 'siakad/ubah/$1';
$route['siakad/hapus/(:num)']['post'] = 'siakad/hapus/$1';