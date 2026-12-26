<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Services\EventRegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class RegistrationController extends Controller
{
    public function __construct(private EventRegistrationService $registrations) {}

    public function register(Event $event): RedirectResponse
    {
        try {
            $registration = $this->registrations->register($event, auth()->user());
        } catch (HttpExceptionInterface $e) {
            return back()->withErrors(['registration' => $e->getMessage()]);
        }

        return redirect()->route('peserta.tiket.show', $registration)
            ->with('status', "Pendaftaran berhasil. Tiket digitalmu aktif: {$registration->ticket_code}");
    }

    public function cancel(EventRegistration $registration): RedirectResponse
    {
        Gate::authorize('updateOwn', $registration);

        try {
            $this->registrations->cancel($registration);
        } catch (HttpExceptionInterface $e) {
            return back()->withErrors(['registration' => $e->getMessage()]);
        }

        return redirect()->route('peserta.dashboard')->with('status', 'Pendaftaran event dibatalkan.');
    }
}
