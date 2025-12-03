<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->add('/', 'Home::index');
$routes->add('home', 'Home::index');
$routes->add('home/displayDb', 'Home::displayDb');
$routes->add('home/displayDb/(:any)', 'Home::displayDb/$1');
$routes->add('home/ajaxDatatable', 'Home::ajaxDatatable');
$routes->add('home/export/(:any)', 'Home::export/$1');
$routes->add('home/exportCSV/(:any)', 'Home::exportCSV/$1');
$routes->add('home/filterTable', 'Home::filterTable');