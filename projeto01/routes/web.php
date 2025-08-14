<?php

use App\Models\Client;
use App\Models\Produto;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cliente', function () {
    //Buscar no banco o cliente do $id
    return Client::get();
});

Route::get('/produto', function () {
    //Buscar no banco o cliente do $id
    return Produto::get();
});
