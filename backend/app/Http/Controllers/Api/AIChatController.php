<?php

namespace App\Http\Controllers\Api;

use App\Ai\Agents\FinanceAssistant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Laravel\Ai\Models\Conversation;

class AIChatController extends Controller
{
    public function chat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => ['required', 'string', 'max:10000'],
            'conversation_id' => ['nullable', 'string', 'max:36'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data permintaan tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = $request->user();
        $conversationId = $request->input('conversation_id');

        $agent = new FinanceAssistant();

        if ($conversationId) {
            $ownedConversation = Conversation::query()
                ->where('id', $conversationId)
                ->where(
                    'participant_type',
                    Conversation::participantType($user)
                )
                ->where(
                    'participant_id',
                    Conversation::participantKey($user)
                )
                ->exists();

            if (!$ownedConversation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Percakapan tidak ditemukan.',
                ], 404);
            }

            $agent->continue($conversationId, as: $user);
        } else {
            $agent->forUser($user);
        }

        $response = $agent->prompt($request->input('message'));

        return response()->json([
            'success' => true,
            'message' => $response->text,
            'conversation_id' => $response->conversationId,
        ]);
    }
}