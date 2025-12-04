<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthManager extends Controller
{
    function login()
    {
       return view(view: 'auth.login');
    }

    function loginPost(Request $request)
    {
        // Handle login logic here
    }
}
