<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;

class NewsController extends Controller
{
    // GET /api/news
    public function index()
    {
        $news = News::published()
            ->orderBy('published_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Daftar Berita',
            'total'   => $news->count(),
            'data'    => $news,
        ], 200);
    }

    // GET /api/news/{id}
    public function show($id)
    {
        $news = News::published()->find($id);

        if (!$news) {
            return response()->json(['message' => 'Berita tidak ditemukan'], 404);
        }

        return response()->json([
            'message' => 'Detail Berita',
            'data'    => $news,
        ], 200);
    }
}
