<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('info', 'Info::index');

// Laboratorio de rutas (UT5 · P01)
$routes->get('laboratorio', 'Laboratorio::index', ['as' => 'lab.index']);
$routes->get('laboratorio/nuevo', 'Laboratorio::nuevo', ['as' => 'lab.nuevo']);
$routes->post('laboratorio', 'Laboratorio::guardar');
$routes->get('laboratorio/(:num)', 'Laboratorio::ficha/$1', ['as' => 'lab.ficha']);
$routes->get('laboratorio/autor/(:segment)', 'Laboratorio::autor/$1');
$routes->get('laboratorio/idioma/(:alpha)', 'Laboratorio::idioma/$1');
$routes->get('laboratorio/autor/(:segment)/obra/(:num)', 'Laboratorio::obra/$1/$2');
$routes->get('laboratorio/docs/(:any)', 'Laboratorio::documento/$1');
$routes->match(['GET', 'POST'], 'laboratorio/contacto', 'Laboratorio::contacto');
$routes->get('laboratorio/enlaces', 'Laboratorio::enlaces');

// Zona de administración agrupada bajo /admin
$routes->group('admin', static function ($routes) {
    $routes->get('/', 'Admin\Panel::index');
    $routes->get('usuarios', 'Admin\Usuarios::index');
});

// Redirección: /pruebas lleva a /laboratorio
$routes->addRedirect('pruebas', 'laboratorio');

// Página 404 propia con el nombre del alumno
$routes->set404Override(static function () {
    return 'Página no encontrada · ' . esc(config('Proyecto')->alumno);
});
