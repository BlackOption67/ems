<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegistrationController extends Controller
{
    public function index(Event $event): View
    {
        $registrations = $event->registrations()
            ->with('user.programStudi')
            ->latest()
            ->paginate(20);

        return view('admin.registrations.index', compact('event', 'registrations'));
    }

    public function update(Request $request, Registration $registration): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Registration::STATUS)],
        ]);

        $registration->update($data);

        return back()->with('success', 'Status pendaftaran '.$registration->kode.' diperbarui.');
    }

    public function export(Event $event): StreamedResponse
    {
        return response()->streamDownload(function () use ($event) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode', 'Nama', 'NIM', 'Email', 'Prodi', 'Model', 'Total Biaya', 'Status', 'Tanggal Daftar'], ',', '"', '');

            $event->registrations()->with('user.programStudi')->orderBy('id')->each(function ($r) use ($out) {
                fputcsv($out, [
                    $r->kode,
                    $r->user->name,
                    $r->user->nim,
                    $r->user->email,
                    $r->user->programStudi?->nama,
                    $r->kategori,
                    $r->total_biaya,
                    $r->status,
                    $r->created_at->format('Y-m-d H:i'),
                ], ',', '"', '');
            });

            fclose($out);
        }, 'peserta-'.$event->kode.'.csv', ['Content-Type' => 'text/csv']);
    }
}
