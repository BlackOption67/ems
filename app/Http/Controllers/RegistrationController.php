<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventTicket;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    /** Daftar pendaftaran milik mahasiswa yang login. */
    public function index(): View
    {
        $registrations = auth()->user()->registrations()->with('event')->latest()->get();

        return view('registrations.index', compact('registrations'));
    }

    public function create(Event $event): View|RedirectResponse
    {
        if ($redirect = $this->guardRegistration($event)) {
            return $redirect;
        }

        $event->load('programStudi', 'tickets');

        return view('registrations.create', compact('event'));
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        $data = $request->validate([
            'event_ticket_id' => ['required', Rule::exists('event_tickets', 'id')->where('event_id', $event->id)],
            'setuju' => ['accepted'],
        ], [
            'event_ticket_id.required' => 'Pilih model pelaksanaan terlebih dahulu.',
            'event_ticket_id.exists' => 'Model pelaksanaan tidak valid.',
            'setuju.accepted' => 'Anda harus menyetujui syarat dan ketentuan.',
        ]);

        $result = DB::transaction(function () use ($event, $data) {
            // Kunci baris event agar kuota tidak terlampaui saat pendaftaran bersamaan
            $locked = Event::whereKey($event->id)->lockForUpdate()->first();

            if ($locked->registrations()->where('user_id', auth()->id())->exists()) {
                return 'duplikat';
            }
            if (! $locked->pendaftaranDibuka()) {
                return 'tutup';
            }

            $ticket = EventTicket::findOrFail($data['event_ticket_id']);

            Registration::create([
                'kode' => 'REG-'.strtoupper(Str::random(8)),
                'user_id' => auth()->id(),
                'event_id' => $locked->id,
                'event_ticket_id' => $ticket->id,
                'kategori' => $ticket->kategori,
                'total_biaya' => $ticket->harga,
                'status' => $ticket->harga == 0 ? 'dikonfirmasi' : 'menunggu',
            ]);

            return 'ok';
        });

        return match ($result) {
            'ok' => redirect()->route('registrations.index')->with('success', 'Pendaftaran berhasil. Selesaikan pembayaran sebelum batas bayar.'),
            'duplikat' => redirect()->route('registrations.index')->with('error', 'Anda sudah terdaftar pada event ini.'),
            default => redirect()->route('events.show', $event->kode)->with('error', 'Pendaftaran sudah ditutup atau kuota penuh.'),
        };
    }

    /** Mahasiswa boleh membatalkan selama status masih "menunggu". */
    public function destroy(Registration $registration): RedirectResponse
    {
        abort_unless($registration->user_id === auth()->id(), 403);

        if ($registration->status !== 'menunggu') {
            return back()->with('error', 'Pendaftaran yang sudah diproses tidak bisa dibatalkan.');
        }

        $registration->delete();

        return back()->with('success', 'Pendaftaran dibatalkan.');
    }

    private function guardRegistration(Event $event): ?RedirectResponse
    {
        if ($event->registrations()->where('user_id', auth()->id())->exists()) {
            return redirect()->route('registrations.index')->with('error', 'Anda sudah terdaftar pada event ini.');
        }
        if (! $event->pendaftaranDibuka()) {
            return redirect()->route('events.show', $event->kode)->with('error', 'Pendaftaran sudah ditutup atau kuota penuh.');
        }

        return null;
    }
}
