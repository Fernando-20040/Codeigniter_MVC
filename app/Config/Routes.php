<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Alumnos
$routes->get('/alumnos', 'AlumnoController::index');
$routes->get('/alumnos/create', 'AlumnoController::create');
$routes->post('/alumnos/store', 'AlumnoController::store');
$routes->get('/alumnos/edit/(:num)', 'AlumnoController::edit/$1');
$routes->post('/alumnos/update/(:num)', 'AlumnoController::update/$1');
$routes->get('/alumnos/delete/(:num)', 'AlumnoController::delete/$1');

// Cursos
$routes->get('cursos', 'CursoController::index');
$routes->get('cursos/create', 'CursoController::create');
$routes->post('cursos/store', 'CursoController::store');
$routes->get('cursos/edit/(:num)', 'CursoController::edit/$1');
$routes->post('cursos/update/(:num)', 'CursoController::update/$1');
$routes->get('cursos/delete/(:num)', 'CursoController::delete/$1');

// Asignaciones
$routes->get('alumnos/(:num)/cursos/estado', 'AlumnoController::getCursosConEstado/$1'); // JSON cursos + asignado
$routes->post('alumnos/(:num)/cursos/asignar', 'AlumnoController::asignarCursos/$1');     // guardar asignación
$routes->get('alumnos/(:num)/cursos', 'AlumnoController::verCursos/$1');                  // ver asignados
