<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Home;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->post('Process-Register.php', 'Home::send');

$routes->get('Login.php', 'Home::retrieve');

$routes->get('Register-Success.html', 'Home::success');

$routes->get('Register.html', 'Home::index');

$routes->post('Login.php', 'Home::retrieve');

$routes->get('HomePage.html', 'Home::successlogin');

$routes->get('Product_View.php', 'Home::database');
