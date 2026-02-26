<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Motorcycle;
use App\Models\Brand;
use App\Models\News;

class HomeController extends Controller
{
    // GET /api/home  — ringkasan data untuk halaman utama website
    public function index()
    {
        $brand = Brand::first();

        $totalModels    = Motorcycle::active()->count();
        $featuredModels = Motorcycle::with(['primaryImage'])
            ->active()
            ->whereNotIn('price_label', ['prototype', 'concept'])
            ->orderBy('price', 'desc')
            ->limit(6)
            ->get()
            ->map(function ($m) {
                $m->price_display = $m->price_display;
                return $m;
            });

        $latestNews = News::published()
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        return response()->json([
            'message' => 'Selamat datang di Bravo Motor',
            'data'    => [
                'brand'          => $brand,
                'total_models'   => $totalModels,
                'featured_models'=> $featuredModels,
                'latest_news'    => $latestNews,
            ],
        ], 200);
    }
}
