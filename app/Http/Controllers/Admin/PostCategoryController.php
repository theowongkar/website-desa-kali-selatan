<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PostCategoryController extends Controller
{
    public function index(Request $request)
    {
        // Validasi Input
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        // Judul Halaman
        $title = 'Data Kategori Postingan';

        // Data Kategori Postingan
        $categories = PostCategory::query()
            ->withCount('posts')
            ->when(!empty($validated['search']), function ($query) use ($validated) {
                $search = trim($validated['search']);

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(!empty($validated['start_date']), function ($query) use ($validated) {
                $query->whereDate('created_at', '>=', $validated['start_date']);
            })
            ->when(!empty($validated['end_date']), function ($query) use ($validated) {
                $query->whereDate('created_at', '<=', $validated['end_date']);
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        // AJAX Response
        if ($request->ajax()) {
            return response()->json([
                'html' => view(
                    'pages.admin.post-categories.partials.list',
                    compact('categories')
                )->render(),
            ]);
        }

        return view('pages.admin.post-categories.index', compact('title', 'categories'));
    }

    public function create()
    {
        // Judul Halaman
        $title = 'Tambah Kategori Postingan';

        return view('pages.admin.post-categories.create', compact('title'));
    }

    public function store(Request $request)
    {
        // Validasi Input
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                'unique:post_categories,name',
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ]);

        // Simpan Kategori Postingan
        PostCategory::create($validated);

        return redirect()->route('admin.post-category.index')->with('success', 'Kategori postingan berhasil ditambahkan.');
    }

    public function edit(PostCategory $post_category)
    {
        // Judul Halaman
        $title = 'Edit Kategori Postingan';

        return view('pages.admin.post-categories.edit', compact('title', 'post_category'));
    }

    public function update(Request $request, PostCategory $post_category)
    {
        // Validasi Input
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('post_categories', 'name')->ignore($post_category->id),
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ]);

        // Update Kategori Postingan
        $post_category->update($validated);

        return redirect()->route('admin.post-category.index')->with('success', 'Kategori postingan berhasil diperbarui.');
    }

    public function destroy(PostCategory $post_category)
    {
        // Cek Postingan
        if ($post_category->posts()->exists()) {
            return back()->with('error', 'Pengguna tidak dapat dihapus karena masih memiliki postingan.');
        }

        // Hapus Kategori Postingan
        $post_category->delete();

        return redirect()->route('admin.post-category.index')->with('success', 'Kategori postingan berhasil dihapus.');
    }
}
