<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        Auth::login(Auth::user(), true);

        return redirect("/trending-news");
    }
}