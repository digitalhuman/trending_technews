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

Route::get("/login", [
    \App\Http\Controllers\AuthController::class, "login"
])->middleware("auth.basic");

Route::group(["prefix" => "news", "middleware" => "auth.basic"], function(){
    Route::get("delete/{id}", [\App\Http\Controllers\NewsController::class, "delete"])->name("news.delete");
});

Route::get("/", [\App\Http\Controllers\GeneralController::class, "homepage"]);

Route::get("/facebook/delete", [\App\Http\Controllers\FacebookController::class, "delete"]);
Route::get("/facebook", [\App\Http\Controllers\FacebookController::class, "index"]);

Route::get("oauth2/inoreader/callback", [
    \App\Http\Controllers\InoReaderController::class, "callback"
]);

Route::get("oauth2/inoreader", [
    \App\Http\Controllers\InoReaderController::class, "auth2"
]);

Route::get("/oauth2/facebook", [
    \App\Http\Controllers\FacebookController::class, "auth2"
]);
Route::get("/oauth2/facebook/callback", [
    \App\Http\Controllers\FacebookController::class, "callback"
]);

Route::get("/oauth2/mastodon", [
    \App\Http\Controllers\MastodonController::class, "auth2"
]);
Route::get("/oauth2/mastodon/callback", [
    \App\Http\Controllers\MastodonController::class, "callback"
]);

Route::get("/oauth/linkedin", [
    \App\Http\Controllers\LinkedInController::class, "auth"
]);
Route::get("/oauth/linkedin/callback", [
    \App\Http\Controllers\LinkedInController::class, "callback"
]);
Route::get("/oauth2/twitter", [
    \App\Http\Controllers\TwitterController::class, "auth2"
]);
Route::get("/oauth2/twitter/callback", [
    \App\Http\Controllers\TwitterController::class, "callback2"
]);
Route::get("oauth2/reddit", [
    \App\Http\Controllers\RedditController::class, "auth2"
]);
Route::get("oauth2/reddit/callback", [
    \App\Http\Controllers\RedditController::class, "callback"
]);
Route::get("oauth2/reddit/test", [
    \App\Http\Controllers\RedditController::class, "test"
]);

Route::get("/victor-dev/{iets?}", [\App\Http\Controllers\GeneralController::class, "victor"]);

Route::get("/privacy", [\App\Http\Controllers\GeneralController::class, "privacy"]);
Route::get("/terms", [\App\Http\Controllers\GeneralController::class, "terms"]);

Route::get("/feed", [\App\Http\Controllers\RSSFeedController::class, "index"]);
Route::get("/about", [\App\Http\Controllers\GeneralController::class, "aboutUs"]);
Route::get("/contact", [\App\Http\Controllers\GeneralController::class, "getContact"]);
Route::post("/contact", [\App\Http\Controllers\GeneralController::class, "postContact"])->name("post-contact-form");

Route::get("/{category}/nieuws", [
    \App\Http\Controllers\NewsController::class, "byCategory"
])->name("nieuws-overzicht-by-category")
    ->middleware('cacheResponse');

Route::get("/tag/{tag}", [
    \App\Http\Controllers\NewsController::class, "byTag"
])->name("nieuws-overzicht-by-tag")
    ->middleware('cacheResponse');

Route::get("/overzicht/{maand?}/{jaar?}", [
    \App\Http\Controllers\NewsController::class, "all"
])->name("nieuws-overzicht-maand-jaar")
    ->middleware('cacheResponse');

Route::get("/most-read-news", [
    \App\Http\Controllers\NewsController::class, "mostRead"
])
    ->name("meest-gelezen-nieuws")
    ->middleware('cacheResponse');

Route::get("/trending-news", [
    \App\Http\Controllers\NewsController::class, "index"
])->name("home")
    ->middleware('cacheResponse');

Route::get("/trending-news/{year}/{month?}/{id?}/{title?}", [
    \App\Http\Controllers\NewsController::class, "show"
])->name("show.nieuws.article");
