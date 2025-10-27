<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get(  '/home', function () {
    return 'Bonjour Laravel';
});
Route::get('/acceuil', function(){
    return view('accueil');
});
Route::get('/', function () {
    return view('welcome', ['name' => 'Finn']);
});
Route::get('/test', [TestController::class,'index']);
Route::get('/home/{nom?}', function ($nom = null) {
    if ($nom) {
        return "Bonjour, $nom !";
    }
    return view('accueil');
})->name('home');
Route::get('/salutation/{prenom}', [TestController::class, 'greet'])->name('salutation');
Route::get('/profile/{id}/{age}', function($id,$age){
    return "L'utilisateur $id a $age ans" ;
})->where(['id' => '[0-9]+', 'age' => '[0-9]+']);;
Route::get('/article/{id}', [TestController::class, 'showArticle']);
