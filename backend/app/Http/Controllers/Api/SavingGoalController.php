<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SavingGoal;
use Illuminate\Http\Request;

class SavingGoalController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => SavingGoal::where('user_id', $request->user()->id)
                ->latest()
                ->get(),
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

        $goal = $request->user()
            ->savingGoals()
            ->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Saving goal created successfully',
            'data' => $goal,
        ], 201);
    }

    public function show(Request $request, SavingGoal $savingGoal)
    {
        abort_unless(
            $savingGoal->user_id === $request->user()->id,
            404
        );

        return response()->json([
            'success' => true,
            'data' => $savingGoal,
        ]);
    }

    public function update(Request $request, SavingGoal $savingGoal)
    {
        abort_unless(
            $savingGoal->user_id === $request->user()->id,
            404
        );

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'target_amount' => 'sometimes|required|numeric|min:0.01',
            'saved_amount' => 'sometimes|required|numeric|min:0',
            'target_date' => 'sometimes|nullable|date',
        ]);

        $savingGoal->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Saving goal updated successfully',
            'data' => $savingGoal->fresh(),
        ]);
    }

    public function destroy(Request $request, SavingGoal $savingGoal)
    {
        abort_unless(
            $savingGoal->user_id === $request->user()->id,
            404
        );

        $savingGoal->delete();

        return response()->json([
            'success' => true,
            'message' => 'Saving goal deleted successfully',
        ]);
    }
}