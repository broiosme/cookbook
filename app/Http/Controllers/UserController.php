<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        return view('user.dashboard'); // nanti buat view-nya di resources/views/user/dashboard.blade.php
    }
}
