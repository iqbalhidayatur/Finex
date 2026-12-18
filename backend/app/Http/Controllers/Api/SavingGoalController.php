<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SavingGoal;
use Illuminate\Http\Request;

class SavingGoalController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => SavingGoal::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_amount' => 'required|numeric|min:0.01',
            'saved_amount' => 'nullable|numeric|min:0',
            'target_date' => 'nullable|date',
        ]);

        $goal = SavingGoal::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Saving goal created successfully',
            'data' => $goal,
        ], 201);
    }

    public function show(SavingGoal $savingGoal)
    {
        return response()->json([
            'success' => true,
            'data' => $savingGoal,
        ]);
    }

    public function update(Request $request, SavingGoal $savingGoal)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'target_amount' => 'sometimes|required|numeric|min:0.01',
            'saved_amount' => 'sometimes|required|numeric|min:0',
            'target_date' => 'nullable|date',
        ]);

        $savingGoal->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Saving goal updated successfully',
            'data' => $savingGoal,
        ]);
    }

    public function destroy(SavingGoal $savingGoal)
    {
        $savingGoal->delete();

        return response()->json([
            'success' => true,
            'message' => 'Saving goal deleted successfully',
        ]);
    }
}
