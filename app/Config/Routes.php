<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');


$routes->group('api', static function ($routes)
{
    $routes->post('register', 'Api\AuthController::register');
    $routes->post('login', 'Api\AuthController::login');

    $routes->group('', ['filter' => 'auth'], static function ($routes)
    {
        $routes->post('logout', 'Api\AuthController::logout');

        $routes->get('profile', 'Api\AuthController::profile');

        $routes->get('notices', 'Api\NoticeController::index');

        $routes->get('notices/(:num)', 'Api\NoticeController::show/$1');

        $routes->group('', ['filter' => 'admin'], static function ($routes)
        {
            $routes->post('notices', 'Api\NoticeController::store');

            $routes->put('notices/(:num)', 'Api\NoticeController::update/$1');

            $routes->delete('notices/(:num)', 'Api\NoticeController::delete/$1');
        });
    });
});
