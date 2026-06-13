<?php
/**
 * Application routes.
 *
 * @var \App\Core\Router $router
 *
 * Middleware keys: 'auth' (logged in), 'admin' (admin role), 'guest' (logged out).
 * Specific routes are declared before dynamic ones so they match first.
 */

// ----- Public -----
$router->get('/', 'HomeController@index');
$router->get('/category/{slug}', 'HomeController@category');

// ----- Auth -----
$router->get('/register', 'AuthController@showRegister', ['guest']);
$router->post('/register', 'AuthController@register', ['guest']);
$router->get('/login', 'AuthController@showLogin', ['guest']);
$router->post('/login', 'AuthController@login', ['guest']);
$router->post('/logout', 'AuthController@logout', ['auth']);

// ----- Posts (management) — declare static paths before /posts/{slug} -----
$router->get('/my-posts', 'PostController@mine', ['auth']);
$router->get('/posts/create', 'PostController@create', ['auth']);
$router->post('/posts', 'PostController@store', ['auth']);
$router->get('/posts/{id}/edit', 'PostController@edit', ['auth']);
$router->post('/posts/{id}/update', 'PostController@update', ['auth']);
$router->post('/posts/{id}/delete', 'PostController@destroy', ['auth']);

// Comments
$router->post('/posts/{id}/comments', 'CommentController@store', ['auth']);
$router->post('/comments/{id}/delete', 'CommentController@destroy', ['auth']);

// Public post detail (dynamic, must come last among /posts/*)
$router->get('/posts/{slug}', 'PostController@show');

// ----- Profile -----
$router->get('/profile', 'ProfileController@show', ['auth']);
$router->post('/profile/password', 'ProfileController@updatePassword', ['auth']);

// ----- Admin -----
$router->get('/admin', 'AdminController@dashboard', ['admin']);
$router->get('/admin/posts', 'AdminController@posts', ['admin']);
$router->get('/admin/users', 'AdminController@users', ['admin']);

$router->get('/admin/categories', 'CategoryController@index', ['admin']);
$router->get('/admin/categories/create', 'CategoryController@create', ['admin']);
$router->post('/admin/categories', 'CategoryController@store', ['admin']);
$router->get('/admin/categories/{id}/edit', 'CategoryController@edit', ['admin']);
$router->post('/admin/categories/{id}/update', 'CategoryController@update', ['admin']);
$router->post('/admin/categories/{id}/delete', 'CategoryController@destroy', ['admin']);
