<?php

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

Route::get("/", function(){
    return redirect("/trending-news", 301);
});
Route::get("oauth/linkedin", [
    \App\Http\Controllers\LinkedInController::class, "auth"
]);
Route::get("oauth/linkedin/callback", [
    \App\Http\Controllers\LinkedInController::class, "callback"
]);
Route::get("oauth2/twitter", [
    \App\Http\Controllers\TwitterController::class, "auth2"
]);

Route::get("oauth2/twitter/callback", [
    \App\Http\Controllers\TwitterController::class, "callback2"
]);

Route::get("trending-news", [
    \App\Http\Controllers\NewsController::class, "index"
])->name("home");
Route::get("trending-news/{year}/{month?}/{id?}/{title?}", [
    \App\Http\Controllers\NewsController::class, "show"
])->name("show.nieuws.article");
