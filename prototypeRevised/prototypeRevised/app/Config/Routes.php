<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'WebsiteController::showHomePG');
$routes->get('HomePG', 'WebsiteController::showHomePG');
$routes->get('LoginPG', 'WebsiteController::showLoginPG');
$routes->get('SignUpPG', 'WebsiteController::showSignUpPG');
$routes->get('AccountInfo', 'WebsiteController::showAccountInfo');
$routes->get('Account/Home', 'WebsiteController::exitAccountInfo');
$routes->get('editItem/(:num)', 'WebsiteController::showEditItem/$1');
$routes->post('SignUpPG/processSignup', 'WebsiteController::processSignup');
$routes->post('LoginPG/processLogin', 'WebsiteController::processLogin');
$routes->post('updateItem/(:num)', 'WebsiteController::updateItem/$1');
$routes->get('HomePG/cCorp', 'WebsiteController::cCorpRedirect');
$routes->get('HomePG', 'WebsiteController::showHomePG');
$routes->get('Logout', 'WebsiteController::logout');
$routes->get('addItem', 'WebsiteController::showAddItem');
$routes->post('addItem/process', 'WebsiteController::addItem');
$routes->get('deleteItem/(:num)', 'WebsiteController::deleteItem/$1');
$routes->get('HomePG/(:type)', 'WebsiteController::showHomePG/$1');
$routes->get('itemDetails/(:num)', 'WebsiteController::itemDetails/$1');
$routes->get('Item/Home', 'WebsiteController::exitItemInfo');
$routes->post('purchaseItem/(:num)', 'WebsiteController::purchaseItem/$1');
$routes->get('shoppingCart', 'WebsiteController::shoppingCart');
$routes->post('shoppingCart', 'WebsiteController::purchaseItems');
$routes->post('updatedCart', 'WebsiteController::updateCart');
$routes->get('HomePG/Deals', 'WebsiteController::showDeals');
$routes->get('HomePG/Deals/(:type)', 'WebsiteController::showDeals/$1');
$routes->get('Account/Edit', 'WebsiteController::editAccount');
$routes->post('updateAccount', 'WebsiteController::updateAccount');