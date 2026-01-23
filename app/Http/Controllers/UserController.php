<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function home()
    {
        return view('user.home');
    }

    public function listings()
    {
        // Logic to fetch property listings
        return view('user.listings');
    }

    public function profile()
    {
        // Logic to show user profile
        return view('user.profile');
    }
}
