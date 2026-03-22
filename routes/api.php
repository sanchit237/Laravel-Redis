<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/redis-test', function (Request $request) {
    Redis::set('surname', 'test');
    return Redis::get('surname');
});

Route::get('/cache-test', function (Request $request) {
    Cache::put('name_test', 'cache-testing-1');
    return Cache::get('name_test');
});
