<?php

use App\Routes\Route;
use App\Controllers\HomeController;



Route::get('/shops/show', 'ShopController@show');
Route::dispatch();