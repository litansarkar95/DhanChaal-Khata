<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// main
$route['default_controller'] = 'auth';
$route['404_override'] = 'error_page/not_found';
$route['translate_uri_dashes'] = FALSE;

// ---- login ----
$route['login']           = 'auth/login';
$route['logout']          = 'auth/logout';
$route['change-password'] = 'auth/change_password';
$route['admin']           = 'admin/dashboard';


$route['parties/ledger/(:num)'] = 'reports/ledger_reports/party_statement/$1';
