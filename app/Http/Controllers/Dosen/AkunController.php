<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;

class AkunController extends Controller
{
    /** Pastikan mahasiswa target benar-benar di kelas milik dosen. */
    private function authorizeMahasiswa(User $user): void
    {
        abort_unless($user->isMahasiswa() && $user->kelas?->dosen_id === auth()->id(), 403);
    }

    public function resetPassword(ResetPasswordRequest $request, User $user): RedirectResponse
    {
        $this->authorizeMahasiswa($user);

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

    public function destroy(User $user): RedirectResponse
    {
        $this->authorizeMahasiswa($user);
        $npm = $user->npm;
        $user->delete();

        AuditLog::create([
            'actor_id' => auth()->id(),
            'action' => 'account.deleted',
            'auditable_type' => User::class,
            'auditable_id' => $user->id,
            'meta' => ['npm' => $npm],
        ]);

        return back()->with('status', "Akun {$npm} dihapus.");
    }
}
