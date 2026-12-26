<?php

namespace App\Http\Controllers\Penyelenggara;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    /** Pastikan peserta target terdaftar pada minimal satu event milik penyelenggara. */
    private function authorizePeserta(User $user): void
    {
        abort_unless(
            $user->isPeserta()
                && $user->registrations()
                    ->whereHas('event', fn ($q) => $q->where('penyelenggara_id', auth()->id()))
                    ->exists(),
            403
        );
    }

    public function resetPassword(ResetPasswordRequest $request, User $user): RedirectResponse
    {
        $this->authorizePeserta($user);

        $temporary = ResetPasswordRequest::temporaryPassword();
        $user->update([
            'password' => Hash::make($temporary),
            'must_change_password' => true,
        ]);

        AuditLog::create([
            'actor_id' => auth()->id(),
            'action' => 'account.password_reset',
            'auditable_type' => User::class,
            'auditable_id' => $user->id,
            'meta' => ['npm' => $user->npm],
        ]);

        return back()->with('status', "Password sementara {$user->npm}: {$temporary} (wajib diganti saat login).");
    }
}
