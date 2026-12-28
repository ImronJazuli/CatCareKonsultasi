<?php

namespace App\Http\Controllers;

use App\Exceptions\GeminiServiceException;
use App\Http\Requests\SendChatMessageRequest;
use App\Models\ChatbotReference;
use App\Models\ChatMessage;
use App\Models\Pet;
use App\Services\GeminiChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request, GeminiChatService $gemini): View
    {
        $user = $request->user();

        $messages = ChatMessage::query()
            ->where('user_id', $user->id)
            ->orderBy('id')
            ->get();

        $pets = Schema::hasTable('pets') && $user->isCustomer()
            ? $user->pets()->latest()->get()
            : collect();

        $allRefIds = $messages
            ->pluck('reference_ids')
            ->filter()
            ->flatten()
            ->unique()
            ->values()
            ->all();

        $referencesMap = $allRefIds !== [] && Schema::hasTable('chatbot_references')
            ? ChatbotReference::query()
                ->whereIn('id', $allRefIds)
                ->get(['id', 'title', 'category'])
                ->keyBy('id')
            : collect();

        return view('chat.index', [
            'messages' => $messages,
            'pets' => $pets,
            'referencesMap' => $referencesMap,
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

        $pet = null;
        $petId = $request->validated('pet_id');
        if ($petId && Schema::hasTable('pets')) {
            $pet = Pet::query()->find($petId);
            abort_unless($pet && $pet->user_id === $user->id, 403);
        }

        $history = ChatMessage::query()
            ->where('user_id', $user->id)
            ->orderBy('id')
            ->get();

        try {
            $result = $gemini->generateScreeningReply($history, $pesan, $pet);
        } catch (GeminiServiceException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 503);
        }

        [$userMessage, $modelMessage] = DB::transaction(function () use ($user, $pesan, $result, $pet) {
            $userMsg = ChatMessage::create([
                'user_id' => $user->id,
                'pet_id' => $pet?->id,
                'role' => ChatMessage::ROLE_USER,
                'content' => $pesan,
            ]);

            $modelMsg = ChatMessage::create([
                'user_id' => $user->id,
                'pet_id' => $pet?->id,
                'role' => ChatMessage::ROLE_MODEL,
                'response_mode' => $result['mode'],
                'content' => $result['text'],
                'reference_ids' => $result['reference_ids'],
            ]);

            return [$userMsg, $modelMsg];
        });

        return response()->json([
            'status' => 'ok',
            'mode' => $result['mode'],
            'reply' => $modelMessage->content,
            'urgency' => $modelMessage->urgencyLevel(),
            'reference_ids' => $result['reference_ids'],
            'references' => $result['references'],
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
