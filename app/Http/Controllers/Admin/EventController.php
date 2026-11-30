<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\ProgramStudi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EventController extends Controller
{
    private const KATEGORI = ['Online', 'Offline', 'Pemakalah'];

    public function index(): View
    {
        $events = Event::with('programStudi')->latest()->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        return view('admin.events.form', [
            'event' => new Event(['status' => 'publish']),
            'prodis' => ProgramStudi::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $tickets = $this->validTickets($request);

        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('banners', 'public');
        }

        $event = Event::create($data);
        $this->syncTickets($event, $tickets);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dibuat.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', [
            'event' => $event->load('tickets'),
            'prodis' => ProgramStudi::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $request->validate($this->rules($event));
        $tickets = $this->validTickets($request);

        if ($request->hasFile('banner')) {
            if ($event->banner) {
                Storage::disk('public')->delete($event->banner);
            }
            $data['banner'] = $request->file('banner')->store('banners', 'public');
        }

        $event->update($data);
        $this->syncTickets($event, $tickets);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->banner) {
            Storage::disk('public')->delete($event->banner);
        }
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event dihapus.');
    }

    private function rules(?Event $event = null): array
    {
        return [
            'kode' => ['required', 'string', 'max:50', Rule::unique('events', 'kode')->ignore($event?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'program_studi_id' => ['required', 'exists:program_studis,id'],
            'deskripsi' => ['required', 'string'],
            'narasumber' => ['required', 'string', 'max:255'],
            'venue' => ['required', 'string', 'max:255'],
            'alamat_venue' => ['nullable', 'string', 'max:255'],
            'ketentuan_venue' => ['nullable', 'string'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'batas_daftar' => ['required', 'date'],
            'batas_bayar' => ['required', 'date', 'after_or_equal:batas_daftar'],
            'kuota' => ['required', 'integer', 'min:1'],
            'banner' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'publish'])],
        ];
    }

    private function validTickets(Request $request): array
    {
        $request->validate([
            'tickets.*' => ['nullable', 'integer', 'min:0'],
        ], [
            'tickets.*.integer' => 'Harga tiket harus berupa angka.',
            'tickets.*.min' => 'Harga tiket tidak boleh negatif.',
        ]);

        $tickets = $request->input('tickets', []);
        $terisi = collect(self::KATEGORI)->filter(fn ($k) => ($tickets[$k] ?? '') !== '' && ($tickets[$k] ?? null) !== null);

        if ($terisi->isEmpty()) {
            throw ValidationException::withMessages(['tickets' => 'Isi minimal satu kategori tiket (isi 0 untuk gratis).']);
        }

        return $tickets;
    }

    private function syncTickets(Event $event, array $tickets): void
    {
        foreach (self::KATEGORI as $kategori) {
            $harga = $tickets[$kategori] ?? null;

            if ($harga === null || $harga === '') {
                $event->tickets()->where('kategori', $kategori)->delete();
            } else {
                $event->tickets()->updateOrCreate(['kategori' => $kategori], ['harga' => (int) $harga]);
            }
        }
    }
}
