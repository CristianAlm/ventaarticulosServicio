<?php
require_once './libs/Router.php';
require_once './api/ProductoApiController.php';

$router = new Router();

// Rutas API REST
$router->addRoute('productos', 'GET', 'ProductoApiController', 'getProductos');
$router->addRoute('productos/:ID', 'GET', 'ProductoApiController', 'getProducto');
$router->addRoute('productos', 'POST', 'ProductoApiController', 'addProducto');
$router->addRoute('productos/:ID', 'PUT', 'ProductoApiController', 'updateProducto');

// Ejecutar
$router->route($_GET['resource'], $_SERVER['REQUEST_METHOD']);
