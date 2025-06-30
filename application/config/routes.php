<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth/login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth routes
$route['login'] = 'auth/login';
$route['register'] = 'auth/register';
$route['logout'] = 'auth/logout';

// Dashboard routes
$route['dashboard'] = 'dashboard/index';
$route['dashboard/daily-summary'] = 'dashboard/daily_summary';
$route['dashboard/weekly-stats'] = 'dashboard/weekly_stats';
$route['dashboard/monthly-stats'] = 'dashboard/monthly_stats';

// Vehicle management routes
$route['vehicles'] = 'vehicles/index';
$route['vehicles/add'] = 'vehicles/add';
$route['vehicles/edit/(:num)'] = 'vehicles/edit/$1';
$route['vehicles/delete/(:num)'] = 'vehicles/delete/$1';

// Reports routes
$route['reports'] = 'reports/index';
$route['reports/export'] = 'reports/export';

// Profile routes
$route['profile'] = 'profile/index';
$route['profile/update'] = 'profile/update';

// API routes
$route['api/auth/login'] = 'api/auth/login';
$route['api/auth/register'] = 'api/auth/register';
$route['api/auth/logout'] = 'api/auth/logout';

$route['api/vehicles'] = 'api/vehicles/index';
$route['api/vehicles/(:num)'] = 'api/vehicles/view/$1';
$route['api/vehicles/add'] = 'api/vehicles/add';
$route['api/vehicles/edit/(:num)'] = 'api/vehicles/edit/$1';
$route['api/vehicles/delete/(:num)'] = 'api/vehicles/delete/$1';

$route['api/dashboard/daily-summary'] = 'api/dashboard/daily_summary';
$route['api/dashboard/weekly-stats'] = 'api/dashboard/weekly_stats';
$route['api/dashboard/monthly-stats'] = 'api/dashboard/monthly_stats'; 