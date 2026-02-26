<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Motorcycle;

class AdminMotorcycleController extends Controller
{
    // GET /api/admin/motorcycles  — semua motor termasuk yang tidak aktif
    public function index()
    {
        $motorcycles = Motorcycle::with(['brand', 'primaryImage'])
            ->orderBy('id')
            ->get()
            ->map(function ($m) {
                $m->price_display = $m->price_display;
                return $m;
            });

        return response()->json([
            'message' => 'Daftar Semua Motor (Admin)',
            'total'   => $motorcycles->count(),
            'data'    => $motorcycles,
        ], 200);
    }

    // POST /api/admin/motorcycles
    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand_id'    => 'nullable|exists:brands,id',
            'name_models' => 'required|string|max:255',
            'type'        => 'nullable|string|max:100',
            'engine_cc'   => 'required|integer|min:50|max:9999',
            'stroke'      => 'nullable|in:2T,4T',
            'power'       => 'nullable|numeric|min:0',
            'price'       => 'nullable|integer|min:0',
            'price_label' => 'nullable|in:normal,prototype,concept',
            'description' => 'nullable|string',
            'thumbnail'   => 'nullable|string|max:255',
            'is_active'   => 'boolean',
        ]);

        $motorcycle = Motorcycle::create($validated);

        return response()->json([
            'message' => 'Motor berhasil ditambahkan',
            'data'    => $motorcycle,
        ], 201);
    }

    // GET /api/admin/motorcycles/{id}
    public function show($id)
    {
        $motorcycle = Motorcycle::with(['brand', 'images'])->find($id);

        if (!$motorcycle) {
            return response()->json(['message' => 'Motor tidak ditemukan'], 404);
        }

        $data = $motorcycle->toArray();
        $data['price_display'] = $motorcycle->price_display;

        return response()->json(['message' => 'Detail Motor', 'data' => $data], 200);
    }

    // PUT /api/admin/motorcycles/{id}
    public function update(Request $request, $id)
    {
        $motorcycle = Motorcycle::find($id);

        if (!$motorcycle) {
            return response()->json(['message' => 'Motor tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'brand_id'    => 'nullable|exists:brands,id',
            'name_models' => 'sometimes|string|max:255',
            'type'        => 'nullable|string|max:100',
            'engine_cc'   => 'sometimes|integer|min:50|max:9999',
            'stroke'      => 'nullable|in:2T,4T',
            'power'       => 'nullable|numeric|min:0',
            'price'       => 'nullable|integer|min:0',
            'price_label' => 'nullable|in:normal,prototype,concept',
            'description' => 'nullable|string',
            'thumbnail'   => 'nullable|string|max:255',
            'is_active'   => 'boolean',
        ]);

        $motorcycle->update($validated);

        return response()->json([
            'message' => 'Motor berhasil diupdate',
            'data'    => $motorcycle,
        ], 200);
    }

    // DELETE /api/admin/motorcycles/{id}
    public function destroy($id)
    {
        $motorcycle = Motorcycle::find($id);

        if (!$motorcycle) {
            return response()->json(['message' => 'Motor tidak ditemukan'], 404);
        }

        $motorcycle->delete();

        return response()->json(['message' => 'Motor berhasil dihapus'], 200);
    }
}
