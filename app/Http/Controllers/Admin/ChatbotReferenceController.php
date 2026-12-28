<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreChatbotReferenceRequest;
use App\Models\ChatbotReference;
use App\Services\AdminWorkspaceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ChatbotReferenceController extends Controller
{
    public function index(Request $request, AdminWorkspaceService $workspace): View|JsonResponse
    {
        if ($request->expectsJson()) {
            $references = Schema::hasTable('chatbot_references')
                ? ChatbotReference::query()->with('updatedBy:id,name')->orderByDesc('is_active')->latest('id')->get()
                : collect();

            return response()->json([
                'references' => $references->map(fn (ChatbotReference $r) => $r->toWorkspaceArray())->values()->all(),
            ]);
        }

        return view('admin.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'references',
            ]),
        ]);
    }

    public function store(StoreChatbotReferenceRequest $request, AdminWorkspaceService $workspace): JsonResponse
    {
        if (! Schema::hasTable('chatbot_references')) {
            return response()->json([
                'message' => 'Tabel rujukan chatbot belum dimigrasi.',
            ], 503);
        }

        $validated = $request->validated();
        $validated['updated_by'] = $request->user()->id;

        $reference = ChatbotReference::create($validated);

        return response()->json([
            'message' => "Rujukan \"{$reference->title}\" berhasil ditambahkan.",
            'reference' => $reference->fresh('updatedBy')->toWorkspaceArray(),
            'dashboard' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'references',
            ]),
        ], 201);
    }

    public function update(
        StoreChatbotReferenceRequest $request,
        ChatbotReference $reference,
        AdminWorkspaceService $workspace,
    ): JsonResponse {
        $validated = $request->validated();
        $validated['updated_by'] = $request->user()->id;

        $reference->update($validated);

        return response()->json([
            'message' => "Rujukan \"{$reference->title}\" berhasil diperbarui.",
            'reference' => $reference->fresh('updatedBy')->toWorkspaceArray(),
            'dashboard' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'references',
            ]),
        ]);
    }

    public function destroy(
        Request $request,
        ChatbotReference $reference,
        AdminWorkspaceService $workspace,
    ): JsonResponse {
        abort_unless($request->user()?->isAdmin(), 403);

        $title = $reference->title;
        $reference->delete();

        return response()->json([
            'message' => "Rujukan \"{$title}\" berhasil dihapus.",
            'dashboard' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'references',
            ]),
        ]);
    }
}
