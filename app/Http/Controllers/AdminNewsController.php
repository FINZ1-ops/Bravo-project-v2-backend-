<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;

class AdminNewsController extends Controller
{
    // GET /api/admin/news
    public function index()
    {
        $news = News::orderBy('created_at', 'desc')->get();

        return response()->json([
            'message' => 'Daftar Semua Berita (Admin)',
            'total'   => $news->count(),
            'data'    => $news,
        ], 200);
    }

    // POST /api/admin/news
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'thumbnail'    => 'nullable|string|max:255',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        // Jika is_published true tapi published_at kosong, isi hari ini
        if (!empty($validated['is_published']) && empty($validated['published_at'])) {
            $validated['published_at'] = now()->toDateString();
        }

        $news = News::create($validated);

        return response()->json([
            'message' => 'Berita berhasil ditambahkan',
            'data'    => $news,
        ], 201);
    }

    // GET /api/admin/news/{id}
    public function show($id)
    {
        $news = News::find($id);

        if (!$news) {
            return response()->json(['message' => 'Berita tidak ditemukan'], 404);
        }

        return response()->json(['message' => 'Detail Berita', 'data' => $news], 200);
    }

    // PUT /api/admin/news/{id}
    public function update(Request $request, $id)
    {
        $news = News::find($id);

        if (!$news) {
            return response()->json(['message' => 'Berita tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'title'        => 'sometimes|string|max:255',
            'content'      => 'sometimes|string',
            'thumbnail'    => 'nullable|string|max:255',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        if (!empty($validated['is_published']) && empty($validated['published_at']) && !$news->published_at) {
            $validated['published_at'] = now()->toDateString();
        }

        $news->update($validated);

        return response()->json([
            'message' => 'Berita berhasil diupdate',
            'data'    => $news,
        ], 200);
    }

    // DELETE /api/admin/news/{id}
    public function destroy($id)
    {
        $news = News::find($id);

        if (!$news) {
            return response()->json(['message' => 'Berita tidak ditemukan'], 404);
        }

        $news->delete();

        return response()->json(['message' => 'Berita berhasil dihapus'], 200);
    }
}
