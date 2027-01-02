<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RawMaterial;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RawMaterialController extends Controller
{
    public function index(Request $request)
    {
        $materials = $request->user()
            ->rawMaterials()
            ->with(['prices' => function ($query) {
                $query->latest('recorded_at');
            }])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $materials,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('raw_materials')
                    ->where('user_id', $request->user()->id),
            ],
            'default_unit' => 'required|string|max:30',
            'description' => 'nullable|string',
        ]);

        $material = $request->user()
            ->rawMaterials()
            ->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Raw material created successfully',
            'data' => $material,
        ], 201);
    }

    public function show(Request $request, RawMaterial $rawMaterial)
    {
        abort_unless(
            $rawMaterial->user_id === $request->user()->id,
            404
        );

        return response()->json([
            'success' => true,
            'data' => $rawMaterial->load('prices'),
        ]);
    }

    public function update(Request $request, RawMaterial $rawMaterial)
    {
        abort_unless(
            $rawMaterial->user_id === $request->user()->id,
            404
        );

        $validated = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('raw_materials')
                    ->where('user_id', $request->user()->id)
                    ->ignore($rawMaterial->id),
            ],
            'default_unit' => 'sometimes|required|string|max:30',
            'description' => 'sometimes|nullable|string',
        ]);

        $rawMaterial->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Raw material updated successfully',
            'data' => $rawMaterial->fresh(),
        ]);
    }

    public function destroy(Request $request, RawMaterial $rawMaterial)
    {
        abort_unless(
            $rawMaterial->user_id === $request->user()->id,
            404
        );

        $rawMaterial->delete();

        return response()->json([
            'success' => true,
            'message' => 'Raw material deleted successfully',
        ]);
    }

    public function storePrice(Request $request, RawMaterial $rawMaterial)
    {
        abort_unless(
            $rawMaterial->user_id === $request->user()->id,
            404
        );

        $validated = $request->validate([
            'price' => 'required|numeric|min:0.01',
            'unit' => 'required|string|max:30',
            'supplier_name' => 'nullable|string|max:255',
            'source_type' => 'sometimes|in:manual,internet',
            'source_url' => 'nullable|url|max:2048',
            'location' => 'nullable|string|max:255',
            'recorded_at' => 'nullable|date',
        ]);

        $price = $rawMaterial->prices()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Material price saved successfully',
            'data' => $price,
        ], 201);
    }

    public function priceHistory(Request $request, RawMaterial $rawMaterial)
    {
        abort_unless(
            $rawMaterial->user_id === $request->user()->id,
            404
        );

        return response()->json([
            'success' => true,
            'data' => $rawMaterial->prices()
                ->latest('recorded_at')
                ->get(),
        ]);
    }
}