<?php

namespace App\Http\Controllers;

use App\Exceptions\GeminiServiceException;
use App\Http\Requests\SendChatMessageRequest;
use App\Models\ChatMessage;
use App\Services\GeminiChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request, GeminiChatService $gemini): View
    {
        $messages = ChatMessage::query()
            ->where('user_id', $request->user()->id)
            ->orderBy('id')
            ->get();

        return view('chat.index', [
            'messages' => $messages,
            'isMockMode' => $gemini->isMockMode(),
            'isLiveConfigured' => $gemini->isLiveConfigured(),
        ]);
    }

    public function send(SendChatMessageRequest $request, GeminiChatService $gemini): JsonResponse
    {
        $user = $request->user();
        $pesan = trim($request->validated('message'));

        if ($pesan === '') {
            return response()->json([
                'error' => 'Pesan keluhan tidak boleh kosong.',
            ], 422);
        }

        $history = ChatMessage::query()
            ->where('user_id', $user->id)
            ->orderBy('id')
            ->get();

        try {
            $replyText = $gemini->sendMessage($history, $pesan);
        } catch (GeminiServiceException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 503);
        }

        [$userMessage, $modelMessage] = DB::transaction(function () use ($user, $pesan, $replyText) {
            $userMsg = ChatMessage::create([
                'user_id' => $user->id,
                'role' => ChatMessage::ROLE_USER,
                'content' => $pesan,
            ]);

            $modelMsg = ChatMessage::create([
                'user_id' => $user->id,
                'role' => ChatMessage::ROLE_MODEL,
                'content' => $replyText,
            ]);

            return [$userMsg, $modelMsg];
        });

        return response()->json([
            'status' => 'ok',
            'mode' => $gemini->isMockMode() ? 'mock' : 'live',
            'reply' => $modelMessage->content,
            'urgency' => $modelMessage->urgencyLevel(),
            'user_time' => $userMessage->created_at?->format('H:i'),
            'reply_time' => $modelMessage->created_at?->format('H:i'),
        ]);
    }

    public function reset(Request $request): JsonResponse|RedirectResponse
    {
        ChatMessage::query()
            ->where('user_id', $request->user()->id)
            ->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => 'Percakapan baru dimulai.',
            ]);
        }

        return redirect()->route('chat.index')->with('status', 'Percakapan berhasil direset.');
    }
}
