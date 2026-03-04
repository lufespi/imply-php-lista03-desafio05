<?php

use Http\Route;

Route::view('/home', __DIR__ . '/../../public/frontend/home.php');
Route::view('/admin', __DIR__ . '/../../public/frontend/admin.php');

Route::post('/api/categories', 'CategoryController@create');
Route::get('/api/categories', 'CategoryController@list');
Route::put('/api/categories', 'CategoryController@update');
Route::delete('/api/categories', 'CategoryController@delete');

Route::post('/api/products', 'ProductController@create');
Route::get('/api/products', 'ProductController@list');
Route::put('/api/products', 'ProductController@update');
Route::delete('/api/products', 'ProductController@delete');

Route::post('/api/orders', 'OrderController@create');
Route::get('/api/orders', 'OrderController@list');
Route::put('/api/orders', 'OrderController@update');
Route::delete('/api/orders', 'OrderController@delete');

Route::get('/api/movements', 'MovementController@list');