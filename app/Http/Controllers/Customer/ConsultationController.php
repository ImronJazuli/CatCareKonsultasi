<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ConsultationMessage;
use App\Models\DoctorConsultation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $user = $request->user();

        $consultations = Schema::hasTable('doctor_consultations')
            ? DoctorConsultation::query()
                ->with(['doctor:id,name', 'pet:id,name,species', 'messages'])
                ->where('customer_id', $user->id)
                ->latest('id')
                ->paginate(10)
            : collect();

        if ($request->expectsJson()) {
            return response()->json(['consultations' => $consultations]);
        }

        return view('consultations.index', [
            'consultations' => $consultations,
        ]);
    }

    public function show(Request $request, DoctorConsultation $consultation): View
    {
        abort_unless(
            $request->user()?->isCustomer() && $consultation->customer_id === $request->user()->id,
            403
        );

        if (Schema::hasTable('consultation_messages')) {
            $consultation->messages()
                ->where('sender_role', ConsultationMessage::SENDER_DOKTER)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        $consultation->load(['doctor', 'pet', 'recommendedProduct', 'messages.sender']);

        return view('consultations.show', [
            'consultation' => $consultation,
        ]);
    }

    public function replyMessage(Request $request, DoctorConsultation $consultation): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && $user->isCustomer() && $consultation->customer_id === $user->id, 403);

        if (! Schema::hasTable('consultation_messages')) {
            return back()->with('error', 'Tabel pesan konsultasi belum siap.');
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'message.required' => 'Pesan balasan tidak boleh kosong.',
        ]);

        $msg = ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => $user->id,
            'sender_role' => ConsultationMessage::SENDER_CUSTOMER,
            'message' => trim($validated['message']),
        ]);

        $consultation->status_updated_at = now();
        $consultation->save();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pesan lanjutan berhasil dikirim ke dokter.',
                'entry' => $msg->fresh('sender')->toWorkspaceArray(),
            ], 201);
        }

        return redirect()
            ->route('consultations.show', $consultation)
            ->with('success', 'Pesan Anda terkirim ke dokter hewan.');
    }
}
