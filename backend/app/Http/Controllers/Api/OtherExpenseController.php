<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OtherExpense;
use Illuminate\Http\Request;

class OtherExpenseController extends Controller
{
    public function index(Request $request)
    {
        $items = OtherExpense::where('user_id', $request->user()->id)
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
            'category' => 'nullable|string|max:100',
            'amount' => 'required|numeric|min:0',
            'frequency' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);

        $item = OtherExpense::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
            'category' => $validated['category'] ?? null,
            'amount' => $validated['amount'],
            'frequency' => $validated['frequency'] ?? 'One-time',
            'description' => $validated['description'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Other expense created successfully.',
            'data' => $item,
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $item = OtherExpense::where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = OtherExpense::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'amount' => 'required|numeric|min:0',
            'frequency' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);

        $item->update([
            'name' => $validated['name'],
            'category' => $validated['category'] ?? null,
            'amount' => $validated['amount'],
            'frequency' => $validated['frequency'] ?? 'One-time',
            'description' => $validated['description'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Other expense updated successfully.',
            'data' => $item,
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $item = OtherExpense::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Other expense deleted successfully.',
        ]);
    }
}