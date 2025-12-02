<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
// $route['default_controller'] = 'customer';
// $route['404_override'] = '';
// $route['translate_uri_dashes'] = FALSE;
// $route['auth'] = 'auth/adminsLogin';
// $route['auth'] = 'auth/customerLogin';
// $route['auth/register'] = 'customerLogin';
// $route['customer'] = 'customer/index';
// $route['dashboard'] = 'Dashboard/index';

$route['default_controller'] = 'customer';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Pastikan hanya ada satu rute untuk 'auth'
$route['auth/adminLogin'] = 'auth/adminLogin';  // Login Admin
$route['dashboard'] = 'dashboard';
$route['admin'] = 'admin/index';
$route['admin/index'] = 'admin/index';
$route['admin/add'] = 'admin/add';
$route['admin/edit/(:any)'] = 'admin/edit/$1';
$route['booking'] = 'booking/manage';
$route['booking/cancel'] = 'booking/cancel';



$route['auth/register'] = 'auth/customerLogin';  // Rute untuk halaman registrasi
$route['auth/login'] = 'auth/customerLogin';  // Default login untuk customer
$route['customer'] = 'customer/index';
$route['booking/form/(:num)'] = 'booking_form/$1';
$route['Bookings'] = 'customer/Bookings';



// $route['menu/listmenu'] = 'Menu/listmenu';

// Rute untuk AJAX request
// $route['menu/form_tambah_menu'] = 'menu/form_tambah_menu';
// $route['menu/listmenu'] = 'menu/listmenu';
