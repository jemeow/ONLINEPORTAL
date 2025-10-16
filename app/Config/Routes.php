<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('announcements', 'Announcement::index');
$routes->get('teacher/dashboard', 'Teacher::dashboard');
$routes->get('admin/dashboard', 'Admin::dashboard');
$routes->group('admin', ['filter' => 'roleauth'], function($routes){
    $routes->get('dashboard', 'Admin::dashboard');
});
$routes->group('teacher', ['filter' => 'roleauth'], function($routes){
    $routes->get('dashboard', 'Teacher::dashboard');
});