<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::with('programStudi')
            ->where('status', 'publish')
            ->when($request->filled('prodi'), fn ($q) => $q->where('program_studi_id', $request->prodi))
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = $request->q;
                $q->where(fn ($w) => $w->where('nama', 'like', "%{$s}%")->orWhere('narasumber', 'like', "%{$s}%"));
            })
            ->when($request->filled('kode'), fn ($q) => $q->where('kode', 'like', '%'.$request->kode.'%'))
            ->orderBy('tanggal_mulai')
            ->paginate(9)
            ->withQueryString();

        return view('events.index', [
            'events' => $events,
            'prodis' => ProgramStudi::orderBy('id')->get(),
        ]);
    }

    public function show(Event $event): View
    {
        abort_if($event->status !== 'publish' && ! (auth()->user()?->isAdmin()), 404);

        $event->load('programStudi', 'tickets');

        $sudahDaftar = auth()->check()
            && $event->registrations()->where('user_id', auth()->id())->exists();

        return view('events.show', compact('event', 'sudahDaftar'));
    }
}
