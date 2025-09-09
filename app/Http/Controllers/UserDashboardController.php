<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        // Ambil data resep dari database
        // Pastikan kamu punya model Recipe
        $recipes = Recipe::with('category')
            ->latest()
            ->take(8) // ambil 8 resep terbaru
            ->get();

        // Kirim data ke view
        return view('user.dashboard', compact('recipes'));
    }
}
