<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = $request->user()
            ->products()
            ->with('materials')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_quantity' => 'required|numeric|min:0.001',
            'base_unit' => 'required|string|max:30',

            'materials' => 'required|array|min:1',
            'materials.*.material_name' => 'required|string|max:255',
            'materials.*.quantity' => 'required|numeric|min:0.001',
            'materials.*.price_per_unit' => 'required|numeric|min:0',
            'materials.*.unit' => 'required|string|max:30',
        ]);

        $product = DB::transaction(function () use ($request, $validated) {
            $product = $request->user()->products()->create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'base_quantity' => $validated['base_quantity'],
                'base_unit' => $validated['base_unit'],
            ]);

            $product->materials()->createMany($validated['materials']);

            return $product;
        });

        return response()->json([
            'success' => true,
            'message' => 'Product and recipe created successfully',
            'data' => $product->load('materials'),
        ], 201);
    }

    public function show(Request $request, Product $product)
    {
        abort_unless($product->user_id === $request->user()->id, 404);

        return response()->json([
            'success' => true,
            'data' => $product->load('materials'),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        abort_unless($product->user_id === $request->user()->id, 404);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'base_quantity' => 'sometimes|required|numeric|min:0.001',
            'base_unit' => 'sometimes|required|string|max:30',

            'materials' => 'sometimes|required|array|min:1',
            'materials.*.material_name' => 'required|string|max:255',
            'materials.*.quantity' => 'required|numeric|min:0.001',
            'materials.*.price_per_unit' => 'required|numeric|min:0',
            'materials.*.unit' => 'required|string|max:30',
        ]);

        DB::transaction(function () use ($product, $validated) {
            $product->update([
                'name' => $validated['name'] ?? $product->name,
                'description' => array_key_exists('description', $validated)
                    ? $validated['description']
                    : $product->description,
                'base_quantity' => $validated['base_quantity'] ?? $product->base_quantity,
                'base_unit' => $validated['base_unit'] ?? $product->base_unit,
            ]);

            if (array_key_exists('materials', $validated)) {
                $product->materials()->delete();
                $product->materials()->createMany($validated['materials']);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Product and recipe updated successfully',
            'data' => $product->fresh()->load('materials'),
        ]);
    }

    public function destroy(Request $request, Product $product)
    {
        abort_unless($product->user_id === $request->user()->id, 404);

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully',
        ]);
    }
}
