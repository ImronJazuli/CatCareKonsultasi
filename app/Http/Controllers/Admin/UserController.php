<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\DoctorProfile;
use App\Models\User;
use App\Services\AdminWorkspaceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request, AdminWorkspaceService $workspace): JsonResponse|View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        if ($request->expectsJson()) {
            $payload = $workspace->buildPayload($request->user(), ['initialTab' => 'users']);

            return response()->json([
                'users' => $payload['managedUsers'] ?? [],
                'allowedRoles' => $payload['allowedRoles'] ?? User::ACTIVE_ROLES,
                'dashboard' => $payload,
            ]);
        }

        return view('admin.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'users',
            ]),
        ]);
    }

    public function store(StoreUserRequest $request, AdminWorkspaceService $workspace): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $user = new User([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
        ]);
        $user->role = $validated['role'];
        $user->phone = isset($validated['phone']) && trim((string) $validated['phone']) !== ''
            ? trim((string) $validated['phone'])
            : null;
        $user->is_active = array_key_exists('is_active', $validated)
            ? (bool) $validated['is_active']
            : true;
        $user->email_verified_at = now();
        $user->save();

        $this->ensureDoctorProfileExists($user);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Pengguna \"{$user->name}\" ({$user->roleLabel()}) berhasil ditambahkan.",
                'managedUser' => $workspace->formatManagedUser($user),
                'dashboard' => $workspace->buildPayload($request->user(), ['initialTab' => 'users']),
            ], 201);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Pengguna \"{$user->name}\" berhasil ditambahkan.");
    }

    public function update(
        UpdateUserRequest $request,
        User $managedUser,
        AdminWorkspaceService $workspace,
    ): JsonResponse|RedirectResponse {
        $validated = $request->validated();
        $actor = $request->user();

        if ($managedUser->id === $actor->id) {
            if ($validated['role'] !== User::ROLE_ADMIN || (array_key_exists('is_active', $validated) && ! $validated['is_active'])) {
                throw ValidationException::withMessages([
                    'role' => 'Anda tidak dapat menurunkan peran atau menonaktifkan akun Anda sendiri.',
                ]);
            }
        }

        $managedUser->fill([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
        ]);

        if (! empty($validated['password'])) {
            $managedUser->password = Hash::make($validated['password']);
        }

        $managedUser->role = $validated['role'];
        $managedUser->phone = isset($validated['phone']) && trim((string) $validated['phone']) !== ''
            ? trim((string) $validated['phone'])
            : null;

        if (array_key_exists('is_active', $validated)) {
            $managedUser->is_active = (bool) $validated['is_active'];
        }

        $managedUser->save();
        $this->ensureDoctorProfileExists($managedUser);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Data pengguna \"{$managedUser->name}\" berhasil diperbarui.",
                'managedUser' => $workspace->formatManagedUser($managedUser),
                'dashboard' => $workspace->buildPayload($actor, ['initialTab' => 'users']),
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Data pengguna \"{$managedUser->name}\" berhasil diperbarui.");
    }

    public function toggleActive(
        Request $request,
        User $managedUser,
        AdminWorkspaceService $workspace,
    ): JsonResponse|RedirectResponse {
        abort_unless($request->user()?->isAdmin(), 403);

        if ($managedUser->id === $request->user()->id) {
            throw ValidationException::withMessages([
                'user' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
            ]);
        }

        $managedUser->is_active = ! $managedUser->isActive();
        $managedUser->save();

        $statusText = $managedUser->is_active ? 'diaktifkan' : 'dinonaktifkan';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Akun \"{$managedUser->name}\" berhasil {$statusText}.",
                'managedUser' => $workspace->formatManagedUser($managedUser),
                'dashboard' => $workspace->buildPayload($request->user(), ['initialTab' => 'users']),
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akun \"{$managedUser->name}\" berhasil {$statusText}.");
    }

    private function ensureDoctorProfileExists(User $user): void
    {
        if ($user->isDokter() && Schema::hasTable('doctor_profiles')) {
            DoctorProfile::firstOrCreate(['user_id' => $user->id]);
        }
    }
}
