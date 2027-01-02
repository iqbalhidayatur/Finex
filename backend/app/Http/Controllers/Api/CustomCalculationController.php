<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomCalculation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomCalculationController extends Controller
{
    public function index(Request $request)
    {
        $items = CustomCalculation::with('components')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0.001',
            'description' => 'nullable|string',
            'components' => 'nullable|array',
            'components.*.name' => 'required_with:components|string|max:255',
            'components.*.quantity' => 'required_with:components|numeric|min:0.001',
            'components.*.price_per_unit' => 'required_with:components|numeric|min:0',
        ]);

        $item = DB::transaction(function () use ($request, $validated) {
            $item = CustomCalculation::create([
                'user_id' => $request->user()->id,
                'name' => $validated['name'],
                'quantity' => $validated['quantity'],
                'description' => $validated['description'] ?? null,
            ]);

            if (!empty($validated['components'])) {
                $item->components()->createMany($validated['components']);
            }

            return $item->load('components');
        });

        return response()->json([
            'success' => true,
            'message' => 'Custom calculation created successfully.',
            'data' => $item,
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $item = CustomCalculation::with('components')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = CustomCalculation::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0.001',
            'description' => 'nullable|string',
            'components' => 'nullable|array',
            'components.*.name' => 'required_with:components|string|max:255',
            'components.*.quantity' => 'required_with:components|numeric|min:0.001',
            'components.*.price_per_unit' => 'required_with:components|numeric|min:0',
        ]);

        $item = DB::transaction(function () use ($item, $validated) {
            $item->update([
                'name' => $validated['name'],
                'quantity' => $validated['quantity'],
                'description' => $validated['description'] ?? null,
            ]);

            $item->components()->delete();

            if (!empty($validated['components'])) {
                $item->components()->createMany($validated['components']);
            }

            return $item->load('components');
        });

        return response()->json([
            'success' => true,
            'message' => 'Custom calculation updated successfully.',
            'data' => $item,
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $item = CustomCalculation::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Custom calculation deleted successfully.',
        ]);
    }
}