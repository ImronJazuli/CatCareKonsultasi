<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StorePetRequest;
use App\Http\Requests\Customer\UpdatePetRequest;
use App\Models\Pet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PetController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $species = trim((string) $request->query('species', ''));

        $pets = collect();
        if (Schema::hasTable('pets')) {
            $pets = $request->user()
                ->pets()
                ->when($species !== '' && in_array($species, Pet::SPECIES, true), fn ($query) => $query->where('species', $species))
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('name', 'like', "%{$q}%")
                            ->orWhere('breed', 'like', "%{$q}%")
                            ->orWhere('color_markings', 'like', "%{$q}%")
                            ->orWhere('microchip_number', 'like', "%{$q}%")
                            ->orWhere('allergies', 'like', "%{$q}%");
                    });
                })
                ->latest()
                ->get();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'pets' => $pets->map(fn (Pet $pet) => array_merge($pet->toArray(), [
                    'avatar_url' => $pet->avatarUrl(),
                    'avatar_source' => $pet->avatarSource(),
                ]))->values(),
            ]);
        }

        return view('pets.index', [
            'pets' => $pets,
            'q' => $q,
            'species' => $species,
            'commonBreeds' => Pet::COMMON_BREEDS,
            'recommendedVaccines' => Pet::RECOMMENDED_VACCINES,
            'vaccinationLabels' => Pet::VACCINATION_LABELS,
        ]);
    }

    public function store(StorePetRequest $request): RedirectResponse|JsonResponse
    {
        if (! Schema::hasTable('pets')) {
            return $this->missingTableResponse($request);
        }

        $validated = $request->validated();
        unset($validated['photo'], $validated['remove_photo']);
        $validated['user_id'] = $request->user()->id;

        if ($request->hasFile('photo') && Schema::hasColumn('pets', 'photo_path')) {
            $validated['photo_path'] = $request->file('photo')->store('pets', 'public');
        }

        $pet = Pet::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Profil hewan \"{$pet->name}\" berhasil ditambahkan.",
                'pet' => array_merge($pet->toArray(), [
                    'avatar_url' => $pet->avatarUrl(),
                    'avatar_source' => $pet->avatarSource(),
                ]),
            ], 201);
        }

        return redirect()
            ->route('pets.index')
            ->with('success', "Profil hewan \"{$pet->name}\" berhasil ditambahkan.");
    }

    public function update(UpdatePetRequest $request, Pet $pet): RedirectResponse|JsonResponse
    {
        abort_unless($pet->user_id === $request->user()?->id, 403);

        if (! Schema::hasTable('pets')) {
            return $this->missingTableResponse($request);
        }

        $validated = $request->validated();
        $removePhoto = (bool) ($validated['remove_photo'] ?? false);
        unset($validated['photo'], $validated['remove_photo']);

        if (Schema::hasColumn('pets', 'photo_path')) {
            if ($request->hasFile('photo')) {
                if (! empty($pet->photo_path)) {
                    Storage::disk('public')->delete($pet->photo_path);
                }
                $validated['photo_path'] = $request->file('photo')->store('pets', 'public');
            } elseif ($removePhoto && ! empty($pet->photo_path)) {
                Storage::disk('public')->delete($pet->photo_path);
                $validated['photo_path'] = null;
            }
        }

        $pet->update($validated);
        $fresh = $pet->fresh();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Data \"{$fresh->name}\" berhasil diperbarui.",
                'pet' => array_merge($fresh->toArray(), [
                    'avatar_url' => $fresh->avatarUrl(),
                    'avatar_source' => $fresh->avatarSource(),
                ]),
            ]);
        }

        return redirect()
            ->route('pets.index')
            ->with('success', "Data \"{$pet->name}\" berhasil diperbarui.");
    }

    public function destroy(Request $request, Pet $pet): RedirectResponse|JsonResponse
    {
        abort_unless(
            $request->user()?->isCustomer() && $pet->user_id === $request->user()->id,
            403
        );

        $petName = $pet->name;
        if (! empty($pet->photo_path)) {
            Storage::disk('public')->delete($pet->photo_path);
        }
        $pet->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Data hewan \"{$petName}\" berhasil dihapus.",
            ]);
        }

        return redirect()
            ->route('pets.index')
            ->with('success', "Data hewan \"{$petName}\" berhasil dihapus.");
    }

    private function missingTableResponse(Request $request): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Tabel data hewan belum dimigrasi.',
            ], 503);
        }

        return back()->with('error', 'Tabel data hewan belum siap. Hubungi administrator.');
    }
}
