<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Resell;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResellController extends Controller
{
    public function index(Request $request)
    {
        $resells = Resell::with('costs')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $resells,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0.001',
            'purchase_price' => 'required|numeric|min:0',
            'margin_percent' => 'nullable|numeric|min:0|max:99.99',
            'costs' => 'nullable|array',
            'costs.*.description' => 'required_with:costs|string|max:255',
            'costs.*.amount' => 'required_with:costs|numeric|min:0',
        ]);

        $resell = DB::transaction(function () use ($request, $validated) {
            $resell = Resell::create([
                'user_id' => $request->user()->id,
                'name' => $validated['name'],
                'quantity' => $validated['quantity'],
                'purchase_price' => $validated['purchase_price'],
                'margin_percent' => $validated['margin_percent'] ?? 0,
            ]);

            if (!empty($validated['costs'])) {
                $resell->costs()->createMany($validated['costs']);
            }

            return $resell->load('costs');
        });

        return response()->json([
            'success' => true,
            'message' => 'Resell product created successfully.',
            'data' => $resell,
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $resell = Resell::with('costs')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $resell,
        ]);
    }

    public function update(Request $request, $id)
    {
        $resell = Resell::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0.001',
            'purchase_price' => 'required|numeric|min:0',
            'margin_percent' => 'nullable|numeric|min:0|max:99.99',
            'costs' => 'nullable|array',
            'costs.*.description' => 'required_with:costs|string|max:255',
            'costs.*.amount' => 'required_with:costs|numeric|min:0',
        ]);

        $resell = DB::transaction(function () use ($resell, $validated) {
            $resell->update([
                'name' => $validated['name'],
                'quantity' => $validated['quantity'],
                'purchase_price' => $validated['purchase_price'],
                'margin_percent' => $validated['margin_percent'] ?? 0,
            ]);

            $resell->costs()->delete();

            if (!empty($validated['costs'])) {
                $resell->costs()->createMany($validated['costs']);
            }

            return $resell->load('costs');
        });

        return response()->json([
            'success' => true,
            'message' => 'Resell product updated successfully.',
            'data' => $resell,
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $resell = Resell::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $resell->delete();

        return response()->json([
            'success' => true,
            'message' => 'Resell product deleted successfully.',
        ]);
    }
}