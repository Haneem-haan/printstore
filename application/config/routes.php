<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller']   = 'Home';
$route['404_override']         = '';
$route['translate_uri_dashes'] = FALSE;

// Clean storefront routes
$route['shop']                 = 'Home/shop';
$route['category/(:any)']      = 'Home/Category/$1';
$route['product/(:any)']       = 'Home/view_product/$1';
$route['search']               = 'Home/search';
$route['about']                = 'Home/about_us';
$route['about-us']             = 'Home/about_us';
$route['contact']              = 'Home/contact_us';
$route['quote']                = 'Home/quote';
$route['blog']                 = 'Home/blog';
$route['blog/(:num)']          = 'Home/blog_details/$1';
$route['faq']                  = 'Home/faq';
$route['cart']                 = 'Home/cart';
$route['checkout']             = 'Home/checkout';
$route['order-success/(:any)'] = 'Home/orderSuccess/$1';
