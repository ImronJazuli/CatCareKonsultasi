<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Services\AdminWorkspaceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(Request $request, AdminWorkspaceService $workspace): View
    {
        return view('admin.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'dashboard',
            ]),
        ]);
    }

    public function schedules(Request $request, AdminWorkspaceService $workspace): View
    {
        return view('admin.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'schedules',
            ]),
        ]);
    }

    public function data(Request $request, AdminWorkspaceService $workspace): JsonResponse
    {
        return response()->json($workspace->buildPayload($request->user()));
    }

    public function updateProfile(ProfileUpdateRequest $request, AdminWorkspaceService $workspace): JsonResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return response()->json([
            'message' => 'Profil berhasil diperbarui.',
            'user' => $workspace->formatUser($user),
        ]);
    }
}
