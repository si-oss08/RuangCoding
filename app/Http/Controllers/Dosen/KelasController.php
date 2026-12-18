<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dosen\KelasRequest;
use App\Models\Kelas;
use App\Services\ExamCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function __construct(private ExamCodeService $codes) {}

    public function create(): View
    {
        return view('dosen.kelas.create');
    }

    public function store(KelasRequest $request): RedirectResponse
    {
        $kelas = Kelas::create([
            'dosen_id' => $request->user()->id, // dipaksa dari auth, bukan input
            'name' => $request->name,
            'subject' => $request->subject,
            'class_code' => $this->codes->classesCode(),
        ]);
        return redirect()->route('dosen.kelas.show', $kelas)->with('status', "Kelas dibuat. Kode kelas: {$kelas->class_code}");
    }

    public function show(Kelas $kelas): View
    {
        Gate::authorize('view', $kelas);
        $kelas->load(['sessions', 'mahasiswa']);
        return view('dosen.kelas.show', compact('kelas'));
    }

    public function edit(Kelas $kelas): View
    {
        Gate::authorize('update', $kelas);
        return view('dosen.kelas.edit', compact('kelas'));
    }

    public function update(KelasRequest $request, Kelas $kelas): RedirectResponse
    {
        Gate::authorize('update', $kelas);
        $kelas->update($request->only('name', 'subject')); // class_code tidak bisa diubah lewat form
        return redirect()->route('dosen.kelas.show', $kelas)->with('status', 'Kelas diperbarui.');
    }

    public function destroy(Kelas $kelas): RedirectResponse
    {
        Gate::authorize('delete', $kelas);
        $kelas->delete();
        return redirect()->route('dosen.dashboard')->with('status', 'Kelas dihapus.');
    }

    public function publish(Kelas $kelas): RedirectResponse
    {
        Gate::authorize('publish', $kelas);
        $kelas->update(['is_published' => ! $kelas->is_published]);
        return back()->with('status', $kelas->is_published ? 'Nilai kelas dipublikasikan.' : 'Publikasi nilai ditarik.');
    }
}
