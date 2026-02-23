<?php

use Http\Route;

// Products Routes
Route::post('/products', 'ProductController@create');
Route::get('/products', 'ProductController@list');
Route::put('/products', 'ProductController@update');
Route::delete('/products', 'ProductController@delete');

// Categories Routes
Route::post('/categories', 'CategoryController@create');
Route::get('/categories', 'CategoryController@list');
Route::put('/categories', 'CategoryController@update');
Route::delete('/categories', 'CategoryController@delete');

// Orders Routes
Route::post('/orders', 'OrderController@create');
Route::get('/orders', 'OrderController@list');
Route::put('/orders', 'OrderController@update');
Route::delete('/orders', 'OrderController@delete');

