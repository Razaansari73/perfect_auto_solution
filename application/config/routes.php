<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'dashboard/index';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth routes
$route['login'] = 'auth/login';
$route['register'] = 'auth/register';
$route['logout'] = 'auth/logout';
$route[''] = 'dashboard/index';

// Dashboard routes
$route['dashboard'] = 'dashboard/index';
$route['dashboard/daily-summary'] = 'dashboard/daily_summary';
$route['dashboard/daily-customer-summary'] = 'dashboard/daily_customer_summary';
$route['dashboard/weekly-stats'] = 'dashboard/weekly_stats';
$route['dashboard/monthly-stats'] = 'dashboard/monthly_stats';

// Vehicle management routes
$route['vehicles'] = 'vehicles/index';
$route['vehicles/add'] = 'vehicles/add';
$route['vehicles/edit/(:num)'] = 'vehicles/edit/$1';
$route['vehicles/delete/(:num)'] = 'vehicles/delete/$1';
$route['vehicles/ajax_add'] = 'vehicles/ajax_add';
$route['vehicles/ajax_edit/(:num)'] = 'vehicles/ajax_edit/$1';
$route['vehicles/ajax_delete/(:num)'] = 'vehicles/ajax_delete/$1';
$route['vehicles/ajax_list'] = 'vehicles/ajax_list';

// Reports routes
$route['reports'] = 'reports/index';
$route['reports/filter'] = 'reports/filter';
$route['reports/export_excel'] = 'reports/export_excel';
$route['reports/export_pdf'] = 'reports/export_pdf';
$route['reports/ajax_list'] = 'reports/ajax_list';

// Profile routes
$route['profile'] = 'profile/index';
$route['profile/update'] = 'profile/update';
$route['profile/change_password'] = 'profile/change_password';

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

// Customer management routes
$route['customers'] = 'customers/index';
$route['customers/create'] = 'customers/create';
$route['customers/edit/(:num)'] = 'customers/edit/$1';
$route['customers/delete/(:num)'] = 'customers/delete/$1';
$route['customers/view/(:num)'] = 'customers/view/$1';

// Customer transaction routes
$route['customers/transaction_history'] = 'customers/transaction_history';
$route['customers/export_all_transactions'] = 'customers/export_all_transactions';
$route['customers/ajax_delete_transaction'] = 'customers/ajax_delete_transaction';
$route['customers/ajax_get_transaction_details'] = 'customers/ajax_get_transaction_details';
$route['customers/transactions/(:num)'] = 'customers/transactions/$1';
$route['customers/transaction_detail/(:num)'] = 'customers/transaction_detail/$1';
$route['customers/edit_transaction/(:num)'] = 'customers/edit_transaction/$1';
$route['customers/delete_transaction/(:num)'] = 'customers/delete_transaction/$1';
$route['customers/export_transactions/(:num)'] = 'customers/export_transactions/$1';
$route['customers/ajax_transactions/(:num)'] = 'customers/ajax_transactions/$1';
$route['customers/add_payment/(:num)'] = 'customers/add_payment/$1';
$route['customers/add_charge/(:num)'] = 'customers/add_charge/$1';

// Test routes
$route['test/customers'] = 'test/customers';
$route['test/auth'] = 'test/auth';
