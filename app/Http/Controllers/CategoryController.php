<?php

// app/Http/Controllers/CategoryController.php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class CategoryController extends Controller
{
    // GET /categories - tampilkan semua kategori
    public function index(Request $request): View
    {
        $search = $request->input('search', '');
        $status = $request->input('status'); // 'active' | 'inactive' | null

        $categories = Category::withCount('products')
            ->when($search, fn ($q) => $q->where('name', 'LIKE', "%{$search}%"))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories', 'search', 'status'));
    }

    // GET /categories/create - form tambah kategori
    public function create(): View
    {
        return view('categories.create');
    }

    // POST /categories - simpan kategori baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|min:3|max:100|unique:categories,name',
            'slug'        => 'required|string|max:255|alpha_dash|unique:categories,slug',
            'description' => 'nullable|string|max:1000',
            'is_active'   => 'nullable|boolean',
        ], [
            'name.required'   => 'Nama kategori wajib diisi.',
            'name.unique'     => 'Nama kategori sudah digunakan.',
            'slug.required'   => 'Slug wajib diisi.',
            'slug.unique'     => 'Slug sudah digunakan, coba ubah nama kategori.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, dash, dan underscore.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $category = Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', "Kategori \"{$category->name}\" berhasil ditambahkan!");
    }

    // GET /categories/{category} - detail kategori
    public function show(Category $category): View
    {
        $category->loadCount('products');
        $products = $category->products()->latest()->paginate(10);

        return view('categories.show', compact('category', 'products'));
    }

    // GET /categories/{category}/edit - form edit kategori
    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    // PUT /categories/{category} - update kategori
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required', 'string', 'min:3', 'max:100',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'slug' => [
                'required', 'string', 'max:255', 'alpha_dash',
                Rule::unique('categories', 'slug')->ignore($category->id),
            ],
            'description' => 'nullable|string|max:1000',
            'is_active'   => 'nullable|boolean',
        ], [
            'name.required'   => 'Nama kategori wajib diisi.',
            'name.unique'     => 'Nama kategori sudah digunakan.',
            'slug.required'   => 'Slug wajib diisi.',
            'slug.unique'     => 'Slug sudah digunakan, coba ubah nama kategori.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, dash, dan underscore.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', "Kategori \"{$category->name}\" berhasil diperbarui!");
    }

    // DELETE /categories/{category} - hapus kategori
    public function destroy(Category $category): RedirectResponse
    {
        // Constraint: kategori tidak boleh dihapus jika masih memiliki produk aktif
        $activeProductCount = $category->products()->where('status', 'active')->count();

        if ($activeProductCount > 0) {
            return redirect()->route('categories.index')
                ->with('error', "Kategori \"{$category->name}\" tidak dapat dihapus karena masih memiliki {$activeProductCount} produk aktif.");
        }

        try {
            $nama = $category->name;
            $category->delete();

            return redirect()->route('categories.index')
                ->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
        } catch (QueryException $e) {
            // Tertangkap jika masih ada relasi produk lain (FK constraint restrict)
            return redirect()->route('categories.index')
                ->with('error', "Kategori \"{$category->name}\" tidak dapat dihapus karena masih terkait dengan data produk lain.");
        }
    }
}
