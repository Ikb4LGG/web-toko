<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // 1. Ambil Semua Data (Get All)
    public function index()
    {
        $posts = Post::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar data posts',
            'data'    => $posts
        ], 200);
    }

    // 2. Simpan Data Baru (Create/Store)
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required',
        ]);

        $post = Post::create([
            'title'   => $request->title,
            'slug'    => \Illuminate\Support\Str::slug($request->title),
            'content' => $request->content,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Post Berhasil Ditambahkan!',
            'data'    => $post
        ], 201);
    }

    // 3. Ambil Detail 1 Data (Get Detail) jangan lupa ditambahkan int karena id adalah integer 
    public function show(int $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post Tidak Ditemukan!',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail Post',
            'data'    => $post
        ], 200);
    }

    // 4. Update Data (Update) jangan lupa ditambahkan int karena id adalah integer
    public function update(Request $request, int $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['message' => 'Post Not Found'], 404);
        }

        $post->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Post Berhasil Diubah!',
            'data'    => $post
        ], 200);
    }

    // 5. Hapus Data (Delete) jangan lupa ditambahkan int karena id adalah integer
    public function destroy(int $id)
    {
        $post = Post::find($id);

        if ($post) {
            $post->delete();
            return response()->json([
                'success' => true,
                'message' => 'Post Berhasil Dihapus!',
            ], 200);
        }

        return response()->json(['message' => 'Post Not Found'], 404);
    }
}