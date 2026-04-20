<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function front()
    {
        $posts = Post::latest('id')->get();
        return view('post', compact('posts'));
    }

    public function index()
    {
        $posts = Post::latest('id')->get();
        return view('manage-post-index', compact('posts'));
    }

    public function create()
    {
        return view('manage-post-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required'
        ]);

        $post = new Post();
        $post->content = $validated['content'];
        $post->save();

        return redirect()->route('admin.posts-index')->with('success', 'Post berhasil disimpan!');
    }

    public function edit(Post $post)
    {
        return view('manage-post-edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required'
        ]);

        $post->content = $validated['content'];
        $post->save();

        return redirect()->route('admin.posts-index')->with('success', 'Post berhasil diupdate!');
    }

    public function delete(Post $post)
    {
        // Cari gambar dalam konten, hapus file gambar jika ada sebelum post dihapus
        $content = $post->content;

        // Ambil semua url image yang berbentuk <figure ... <img src="..." ...> ... </figure>
        // atau <img src="..."> langsung di html
        $imageUrls = [];

        // Ambil semua <img src="...">, regex mencari semua src
        if (preg_match_all('/<img[^>]+src="([^"]+)"/i', $content, $matches)) {
            $imageUrls = array_merge($imageUrls, $matches[1]);
        }

        // Selain <img>, juga cek jika ada Trix attachment dengan data-trix-attachment (misal dalam <figure>)
        if (preg_match_all('/data-trix-attachment=[\'"]([^\'"]+)[\'"]/i', $content, $matches)) {
            foreach ($matches[1] as $jsonStr) {
                $json = json_decode(htmlspecialchars_decode($jsonStr), true);
                if (is_array($json) && isset($json['url'])) {
                    $imageUrls[] = $json['url'];
                }
            }
        }

        // Hapus file gambar jika ditemukan di url yang terkait storage local
        foreach ($imageUrls as $url) {
            // Cek apakah url file storage lokal
            // Misal: /storage/uploads/xxx.jpeg
            if (preg_match('#^/storage/#', $url)) {
                // Ubah menjadi path relatif sesuai storage/app/public/
                $relativePath = ltrim(preg_replace('#^/?storage/#', '', $url), '/');
                // Hapus jika file ada
                if (Storage::disk('public')->exists($relativePath)) {
                    Storage::disk('public')->delete($relativePath);
                }
            }
        }

        $post->delete();
        return redirect()->route('admin.posts-index')->with('success', 'Post berhasil dihapus!');
    }

    public function upload(Request $request)
    {
        /**
         * Handle upload gambar dari Trix Editor.
         *
         * Trix Editor mengirim file gambar via AJAX saat user
         * menyisipkan gambar di editor. Controller ini:
         * 1. Menerima file gambar
         * 2. Menyimpan ke storage/app/public/uploads
         * 3. Mengembalikan URL gambar dalam format JSON
         *
         * Response JSON digunakan oleh Trix untuk menampilkan gambar di editor.
         */

        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // Max 5MB
        ]);

        if ($request->hasFile('file')) {
            // Simpan file dengan nama unik ke folder uploads
            $file = $request->file('file');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('uploads', $filename, 'public');

            // Return URL dan path yang bisa diakses publik
            return response()->json([
                'url' => Storage::url($path),
                'path' => $path,
            ]);
        }

        return response()->json(['error' => 'Tidak ada file yang diupload.'], 422);
    }

    /**
     * Handle hapus gambar dari Trix Editor.
     * Menerima 'path' dari client sesuai upload.
     * Menghapus file jika ada. Return JSON.
     */
    public function remove(Request $request)
    {
        $request->validate([
            'path' => 'required|string'
        ]);
        // path yang ditangkatp "/storage/uploads/xxx.jpg"
        $path = $request->input('path');
        // mengubah path dengan menghilangkan /storage/
        $relativePath = ltrim(preg_replace('#^/?storage/#', '', $path), '/');
        // Cek apakah file dengan path relatif tersebut ada di storage publik
        if (Storage::disk('public')->exists($relativePath)) {
            // hapus file tersebut dari storage
            Storage::disk('public')->delete($relativePath);

            return response()->json(['message' => 'Gambar berhasil dihapus.'], 200);
        }

        return response()->json(['error' => 'Gambar tidak ditemukan atau path tidak valid.',], 404);
    }
}
