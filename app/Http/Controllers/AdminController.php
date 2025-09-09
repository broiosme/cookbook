<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard'); // nanti buat view-nya di resources/views/admin/dashboard.blade.php
    }
}
