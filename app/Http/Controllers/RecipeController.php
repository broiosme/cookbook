<?php

namespace App\Http\Controllers;
use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function home(Request $request)
    {
        $q = $request->query('q');
        $recipes = Recipe::with('category')
            ->when($q, fn($query) => $query->where('title', 'like', "%{$q}%"))
            ->latest()->take(8)->get();
        $categories = Category::withCount('recipes')->orderByDesc('recipes_count')->take(6)->get();
        return view('welcome', compact('welcome', 'categories', 'q'));
    }

    public function resep()
    {
        // ambil semua resep
        $recipes = Recipe::latest()->paginate(8);

        return view('resep', compact('recipes'));
    }





    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ✅ Validasi semua field termasuk thumbnail
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:recipes,slug',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'thumbnail' => 'nullable|image|max:2048' // hanya untuk gambar
        ]);

        // ✅ Buat objek Recipe
        $recipe = new Recipe();
        $recipe->title = $validated['title'];
        $recipe->slug = $validated['slug'];
        $recipe->description = $validated['description'];
        $recipe->category_id = $validated['category_id'];

        // ✅ Upload thumbnail jika ada
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $recipe->thumbnail = $path;
        }

        // ✅ Simpan ke database
        $recipe->save();

        return redirect()->route('recipes.index')->with('success', 'Resep berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
