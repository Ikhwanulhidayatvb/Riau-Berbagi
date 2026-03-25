<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        // pakai paginate biar tidak berat kalau data banyak
        $category = Category::latest()->paginate(20);
        return view('backend.category.index', compact('category'));
    }

    public function create()
    {
        return view('backend.category.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'file'  => ['required', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/svg+xml', 'max:1024'], // <= 1MB
        ]);

        // Buat slug unik
        $base = Str::slug($data['title']);
        $slug = $base;
        $i = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        // Simpan icon ke public/img
        $imgName = 'icon_' . now()->timestamp . '.' . $request->file('file')->getClientOriginalExtension();
        $request->file('file')->move(public_path('img'), $imgName);

        Category::create([
            'title' => $data['title'],
            'slug'  => $slug,
            'file'  => $imgName,
        ]);

        return redirect()->route('category')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('backend.category.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'file'  => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/svg+xml', 'max:1024'],
        ]);

        $slug = Str::slug($data['title']);

        if ($request->hasFile('file')) {
            $imgName = 'icon_' . now()->timestamp . '.' . $request->file('file')->getClientOriginalExtension();
            $request->file('file')->move(public_path('img'), $imgName);
            $category->file = $imgName;
        }

        $category->title = $data['title'];
        $category->slug  = $slug;
        $category->save();

        return redirect()->route('category')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        // hapus file fisik
        if ($category->file && file_exists(public_path('img/' . $category->file))) {
            @unlink(public_path('img/' . $category->file));
        }

        $category->delete();

        return redirect()->route('category')->with('success', 'Kategori berhasil dihapus.');
    }
}
