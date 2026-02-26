<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Motorcycle;

class MotorcycleController extends Controller
{
    // GET /api/motorcycles
    public function index(Request $request)
    {
        $query = Motorcycle::with(['brand', 'primaryImage'])->active();

        // Filter by type: GET /api/motorcycles?type=Sport+Fairing
        if ($request->has('type')) {
            $query->ofType($request->type);
        }

        // Filter by stroke: GET /api/motorcycles?stroke=2T
        if ($request->has('stroke')) {
            $query->where('stroke', $request->stroke);
        }

        // Search by name: GET /api/motorcycles?search=evo
        if ($request->has('search')) {
            $query->where('name_models', 'ilike', '%' . $request->search . '%');
        }

        $motorcycles = $query->orderBy('engine_cc')->get();

        return response()->json([
            'message' => 'Daftar Motor Bravo',
            'total'   => $motorcycles->count(),
            'data'    => $motorcycles,
        ], 200);
    }

    // GET /api/motorcycles/{id}
    public function show($id)
    {
        $motorcycle = Motorcycle::with(['brand', 'images'])->find($id);

        if (!$motorcycle) {
            return response()->json(['message' => 'Motor tidak ditemukan'], 404);
        }

        // Tambahkan price_display dari accessor
        $data = $motorcycle->toArray();
        $data['price_display'] = $motorcycle->price_display;

        return response()->json([
            'message' => 'Detail Motor',
            'data'    => $data,
        ], 200);
    }

    // GET /api/motorcycles/types  — daftar semua tipe yang tersedia
    public function types()
    {
        $types = Motorcycle::active()
            ->select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return response()->json([
            'message' => 'Tipe Motor Tersedia',
            'data'    => $types,
        ], 200);
    }
}
