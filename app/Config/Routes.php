<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('form', 'Home::index');
$routes->post('uploadImagemInicial', 'ProcessamentoImg::processarImagem');
