<?php

use App\Routes\Route;

// ==========================================
// ACCUEIL
// ==========================================
// La page d'accueil affiche maintenant directement l'annuaire des crèmeries
Route::get('/', 'ShopController@index');
Route::get('/home', 'ShopController@index');

// ==========================================
// AUTHENTIFICATION
// ==========================================
Route::get('/login', 'AuthController@login');
Route::post('/login', 'AuthController@authenticate');
Route::get('/register', 'AuthController@register');
Route::post('/register', 'AuthController@store');
Route::get('/logout', 'AuthController@logout');

// ==========================================
// COMPTE CLIENT
// ==========================================
Route::get('/account', 'AccountController@index');
Route::get('/account/edit', 'AccountController@edit');
Route::post('/account/edit', 'AccountController@update');
Route::get('/account/orders', 'AccountController@orders');
Route::get('/account/order/show', 'AccountController@orderShow');

// ==========================================
// CRÈMERIES
// ==========================================
Route::get('/shops', 'ShopController@index');
Route::get('/shop/show', 'ShopController@show');
Route::get('/shops/show', 'ShopController@show');
Route::get('/shop/create', 'ShopController@create');
Route::post('/shop/create', 'ShopController@store');
Route::get('/shop/edit', 'ShopController@edit');
Route::post('/shop/edit', 'ShopController@update');
Route::post('/shop/delete', 'ShopController@delete');
Route::get('/shops/favorites', 'ShopController@favorites');
Route::get('/shops/owned', 'ShopController@owned');

// ==========================================
// PRODUITS
// ==========================================
Route::get('/product/show', 'ProductController@show');
Route::get('/product/create', 'ProductController@create');
Route::post('/product/create', 'ProductController@store');
Route::get('/product/edit', 'ProductController@edit');
Route::post('/product/edit', 'ProductController@update');
Route::post('/product/delete', 'ProductController@delete');

// ==========================================
// COMMANDES
// ==========================================
Route::get('/order/checkout', 'OrderController@checkout');
Route::post('/order/checkout', 'OrderController@store');
Route::get('/order/success', 'OrderController@success');
Route::get('/order/show', 'OrderController@show');

// ==========================================
// API
// ==========================================
Route::get('/api/search', 'ApiController@searchShops');
Route::post('/api/check-email', 'ApiController@checkEmail');
Route::post('/api/cities', 'ApiController@citiesByProvince');
Route::post('/api/favorite', 'ApiController@toggleFavorite');
Route::post('/api/review', 'ApiController@addReview');
Route::post('/api/upload-image', 'ApiController@uploadImage');

// ==========================================
// COMMANDES REÇUES (Owner / Admin)
// ==========================================
Route::get('/owner/orders', 'OrderController@ownerOrders');
Route::post('/owner/orders/status', 'OrderController@updateStatus');

// ==========================================
// DISPATCH
// ==========================================
Route::dispatch();