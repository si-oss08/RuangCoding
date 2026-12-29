<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = $request->registerUser();
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', "Pendaftaran berhasil. ID Peserta Anda: {$user->npm}. Simpan untuk masuk kembali.");
    }
}
