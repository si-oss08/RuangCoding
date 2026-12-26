<?php

namespace App\Http\Controllers\Penyelenggara;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penyelenggara\EventRequest;
use App\Models\Event;
use App\Services\CodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    public function __construct(private CodeService $codes) {}

    public function create(): View
    {
        return view('penyelenggara.event.create', ['event' => null]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $isCompetition = $request->boolean('is_competition');

        $event = Event::create([
            'penyelenggara_id' => $request->user()->id, // dipaksa dari auth, bukan input
            'title' => $request->title,
            'slug' => $this->uniqueSlug($request->title),
            'category' => $request->category,
            'description' => $request->description,
            'venue' => $request->venue,
            'mode' => $request->mode,
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
            'registration_deadline' => $request->registration_deadline,
            'quota' => $request->quota,
            'status' => $request->status,
            'event_code' => $this->uniqueEventCode(),
            'is_competition' => $isCompetition,
            'submission_deadline' => $isCompetition ? $request->submission_deadline : null,
            'is_result_published' => false,
        ]);

        return redirect()->route('penyelenggara.event.show', $event)
            ->with('status', "Event dibuat. Kode event: {$event->event_code}");
    }

    public function show(Event $event): View
    {
        Gate::authorize('view', $event);

        $registrations = $event->registrations()
            ->where('status', 'confirmed')
            ->with(['user', 'submission', 'score'])
            ->latest('registered_at')
            ->get();

        $stats = [
            'participants' => $registrations->count(),
            'checked_in' => $registrations->filter(fn ($r) => $r->isCheckedIn())->count(),
            'submissions' => $registrations->filter(fn ($r) => $r->submission !== null)->count(),
            'scored' => $registrations->filter(fn ($r) => $r->score !== null)->count(),
        ];

        return view('penyelenggara.event.show', compact('event', 'registrations', 'stats'));
    }

    public function edit(Event $event): View
    {
        Gate::authorize('update', $event);

        return view('penyelenggara.event.edit', compact('event'));
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);

        $isCompetition = $request->boolean('is_competition');

        $data = [
            'title' => $request->title,
            'category' => $request->category,
            'description' => $request->description,
            'venue' => $request->venue,
            'mode' => $request->mode,
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
            'registration_deadline' => $request->registration_deadline,
            'quota' => $request->quota,
            'status' => $request->status,
            'is_competition' => $isCompetition,
            'submission_deadline' => $isCompetition ? $request->submission_deadline : null,
        ];

        if (! $isCompetition) {
            $data['is_result_published'] = false;
        }

        $event->update($data); // slug & event_code tidak berubah lewat form

        return redirect()->route('penyelenggara.event.show', $event)->with('status', 'Event diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        Gate::authorize('delete', $event);
        $event->delete();

        return redirect()->route('penyelenggara.dashboard')->with('status', 'Event dihapus.');
    }

    public function togglePublish(Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);

        if (! in_array($event->status, ['draft', 'published'], true)) {
            return back()->withErrors(['status' => 'Event yang sedang berlangsung atau sudah selesai tidak dapat dikembalikan ke draft.']);
        }

        $event->update(['status' => $event->status === 'draft' ? 'published' : 'draft']);

        return back()->with('status', $event->status === 'published'
            ? 'Event diterbitkan dan tampil di katalog publik.'
            : 'Event dikembalikan ke draft.');
    }

    public function publishResult(Event $event): RedirectResponse
    {
        Gate::authorize('publishResult', $event);

        if (! $event->is_competition) {
            return back()->withErrors(['result' => 'Hanya event kompetisi yang memiliki hasil juri untuk dipublikasikan.']);
        }

        $event->update(['is_result_published' => ! $event->is_result_published]);

        return back()->with('status', $event->is_result_published
            ? 'Hasil kompetisi dipublikasikan ke peserta.'
            : 'Publikasi hasil kompetisi ditarik.');
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'event';
        $slug = $base;
        $i = 2;

        while (Event::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    private function uniqueEventCode(): string
    {
        do {
            $code = $this->codes->eventCode();
        } while (Event::where('event_code', $code)->exists());

        return $code;
    }
}
