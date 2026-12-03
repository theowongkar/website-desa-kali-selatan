<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Post::class);

        // Validasi Input
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'post_category_id' => ['nullable', 'integer', 'exists:post_categories,id'],
            'status' => ['nullable', 'in:Draf,Terbit,Arsip'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        // Judul Halaman
        $title = 'Data Postingan';

        // Data Kategori Postingan
        $categories = PostCategory::orderBy('name')->get();

        // Data Postingan
        $posts = Post::query()
            ->with(['author', 'category'])
            ->when(! empty($validated['search']), function ($query) use ($validated) {
                $search = trim($validated['search']);

                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhereHas('author', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when(! empty($validated['post_category_id']), function ($query) use ($validated) {
                $query->where('post_category_id', $validated['post_category_id']);
            })
            ->when(
                isset($validated['status']) && $validated['status'] !== '',
                function ($query) use ($validated) {
                    $query->where('status', $validated['status']);
                }
            )
            ->when(! empty($validated['start_date']), function ($query) use ($validated) {
                $query->whereDate('created_at', '>=', $validated['start_date']);
            })
            ->when(! empty($validated['end_date']), function ($query) use ($validated) {
                $query->whereDate('created_at', '<=', $validated['end_date']);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        // AJAX Response
        if ($request->ajax()) {
            return response()->json([
                'html' => view(
                    'pages.admin.posts.partials.list',
                    compact('posts')
                )->render(),
            ]);
        }

        return view('pages.admin.posts.index', compact('title', 'categories', 'posts'));
    }

    public function create()
    {
        Gate::authorize('create', Post::class);

        // Judul Halaman
        $title = 'Tambah Postingan';

        // Data Kategori
        $categories = PostCategory::orderBy('name')->get();

        return view('pages.admin.posts.create', compact('title', 'categories'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Post::class);

        // Validasi Input
        $validated = $request->validate([
            'post_category_id' => [
                'required',
                'integer',
                'exists:post_categories,id',
            ],
            'title' => [
                'required',
                'string',
                'max:150',
            ],
            'content' => [
                'required',
                'string',
            ],
            'thumbnail' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'images' => [
                'nullable',
                'array',
                'max:10',
            ],
            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'status' => [
                'required',
                'in:Draf,Terbit,Arsip',
            ],
        ]);

        // Penulis
        $validated['author_id'] = Auth::id();

        // Upload Thumbnail
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail_path'] = $request->file('thumbnail')
                ->store('posts/thumbnails', 'public');
        }

        // Simpan Postingan
        $post = Post::create(
            collect($validated)->except(['thumbnail', 'images'])->toArray()
        );

        // Upload Gambar Tambahan
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $post->images()->create([
                    'image_path' => $image->store('posts/images', 'public'),
                ]);
            }
        }

        return redirect()->route('admin.post.index')->with('success', 'Postingan berhasil ditambahkan.');
    }

    public function edit(Post $post)
    {
        Gate::authorize('update', $post);

        // Judul Halaman
        $title = 'Edit Postingan';

        // Data Kategori
        $categories = PostCategory::orderBy('name')->get();

        // Data Gambar Tambahan
        $post->load('images');

        return view('pages.admin.posts.edit', compact('title', 'categories', 'post'));
    }

    public function update(Request $request, Post $post)
    {
        Gate::authorize('update', $post);

        // Validasi Input
        $validated = $request->validate([
            'post_category_id' => [
                'required',
                'integer',
                'exists:post_categories,id',
            ],
            'title' => [
                'required',
                'string',
                'max:150',
            ],
            'content' => [
                'required',
                'string',
            ],
            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'images' => [
                'nullable',
                'array',
                'max:10',
            ],
            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'status' => [
                'required',
                'in:Draf,Terbit,Arsip',
            ],
        ]);

        $oldThumbnailPath = $post->thumbnail_path;
        $oldImagePaths = $post->images()->pluck('image_path')->filter()->all();
        $newThumbnailPath = null;
        $newImagePaths = [];

        try {
            if ($request->hasFile('thumbnail')) {
                $newThumbnailPath = $request->file('thumbnail')
                    ->store('posts/thumbnails', 'public');
                $validated['thumbnail_path'] = $newThumbnailPath;
            }

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $newImagePaths[] = $image->store('posts/images', 'public');
                }
            }

            DB::transaction(function () use ($post, $validated, $newImagePaths) {
                $post->update(
                    collect($validated)->except(['thumbnail', 'images'])->toArray()
                );

                if ($newImagePaths) {
                    $post->images()->delete();

                    foreach ($newImagePaths as $newImagePath) {
                        $post->images()->create([
                            'image_path' => $newImagePath,
                        ]);
                    }
                }
            });

            $disk = Storage::disk('public');

            if ($newThumbnailPath && $oldThumbnailPath && $newThumbnailPath !== $oldThumbnailPath) {
                $disk->delete($oldThumbnailPath);
            }

            if ($newImagePaths) {
                foreach ($oldImagePaths as $oldImagePath) {
                    $disk->delete($oldImagePath);
                }
            }
        } catch (\Throwable $exception) {
            $disk = Storage::disk('public');

            if ($newThumbnailPath) {
                $disk->delete($newThumbnailPath);
            }

            foreach ($newImagePaths as $newImagePath) {
                $disk->delete($newImagePath);
            }

            throw $exception;
        }

        return redirect()->route('admin.post.index')->with('success', 'Postingan berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);

        $thumbnailPath = $post->thumbnail_path;
        $imagePaths = $post->images()->pluck('image_path')->filter()->all();

        DB::transaction(function () use ($post) {
            $post->delete();
        });

        $disk = Storage::disk('public');

        if (filled($thumbnailPath)) {
            $disk->delete($thumbnailPath);
        }

        foreach ($imagePaths as $imagePath) {
            $disk->delete($imagePath);
        }

        return redirect()->route('admin.post.index')->with('success', 'Postingan berhasil dihapus.');
    }
}
