<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;

class AdminBrandController extends Controller
{
    // GET /api/admin/brands
    public function index()
    {
        $brands = Brand::withCount('motorcycles')->get();

        return response()->json([
            'message' => 'Daftar Brand',
            'data'    => $brands,
        ], 200);
    }

    // POST /api/admin/brands
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'logo'        => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $brand = Brand::create($validated);

        return response()->json([
            'message' => 'Brand berhasil ditambahkan',
            'data'    => $brand,
        ], 201);
    }

    // PUT /api/admin/brands/{id}
    public function update(Request $request, $id)
    {
        $brand = Brand::find($id);

        if (!$brand) {
            return response()->json(['message' => 'Brand tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'logo'        => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $brand->update($validated);

        return response()->json([
            'message' => 'Brand berhasil diupdate',
            'data'    => $brand,
        ], 200);
    }

    // DELETE /api/admin/brands/{id}
    public function destroy($id)
    {
        $brand = Brand::find($id);

        if (!$brand) {
            return response()->json(['message' => 'Brand tidak ditemukan'], 404);
        }

        $brand->delete();

        return response()->json(['message' => 'Brand berhasil dihapus'], 200);
    }
}
