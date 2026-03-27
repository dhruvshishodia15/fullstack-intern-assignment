<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

$routes = service('routes');

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// Auth Routes
$routes->group('api/auth', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->post('register', 'AuthController::register');
    $routes->post('login', 'AuthController::login');
});

// User Routes (Protected)
$routes->group('api/users', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->post('create', 'UserController::create');
    $routes->get('all', 'UserController::getAllUsers');
    $routes->get('(:num)', 'UserController::getUser/$1');
});

// Teacher Routes (Protected)
$routes->group('api/teachers', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->get('all', 'TeacherController::getAllTeachers');
    $routes->get('(:num)', 'TeacherController::getTeacher/$1');
});

// Health Check
$routes->get('/', 'Home::index');
