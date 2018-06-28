<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->group(['prefix' => 'api/'], function ($app) {
    $app->post('login/','UsersController@authenticate');
    $app->post('register/','UsersController@store');
    $app->post('password/email', 'PasswordController@postEmail');
    $app->post('password/reset/{token}', 'PasswordController@postReset');

    // $app->get('todo/', 'TodoController@index');
    // $app->get('todo/{id}/', 'TodoController@show');
    // $app->put('todo/{id}/', 'TodoController@update');
    // $app->delete('todo/{id}/', 'TodoController@destroy');
});

// $router->get('foo', function () {
//     return 'Hello World';
// });

// $router->post('foo', function () {
//     //
// });

// $router->get('user/{id}', function ($id) {
//     return 'User '.$id;
// });
