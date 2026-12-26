@php
    $isEdit = $event !== null;
    $statuses = $isEdit ? \App\Models\Event::STATUSES : ['draft', 'published'];
    $statusLabels = [
        'draft' => 'Draft (belum tampil di katalog)',
        'published' => 'Published (pendaftaran dibuka)',
        'ongoing' => 'Ongoing (sedang berlangsung)',
        'completed' => 'Completed (selesai)',
        'cancelled' => 'Cancelled (dibatalkan)',
    ];
    $competitionChecked = (bool) old('is_competition', $event?->is_competition ?? false);
@endphp
<form method="POST" action="{{ $action }}" class="p-5 space-y-4" x-data="{ competition: {{ $competitionChecked ? 'true' : 'false' }} }">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div class="sm:col-span-2">
            <label for="title" class="block text-xs font-mono font-bold uppercase mb-1">Judul Event *</label>
            <input id="title" type="text" name="title" value="{{ old('title', $event?->title) }}" required placeholder="Contoh: Hackathon RuangCoding 2026" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
            @error('title') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="category" class="block text-xs font-mono font-bold uppercase mb-1">Kategori *</label>
            <select id="category" name="category" required class="w-full px-3 py-2 text-xs font-mono font-bold bg-white border-2 border-ink">
                @foreach (\App\Models\Event::CATEGORIES as $cat)
                    <option value="{{ $cat }}" {{ old('category', $event?->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            @error('category') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="mode" class="block text-xs font-mono font-bold uppercase mb-1">Mode Pelaksanaan *</label>
            <select id="mode" name="mode" required class="w-full px-3 py-2 text-xs font-mono font-bold bg-white border-2 border-ink">
                @foreach (['offline' => 'Offline', 'online' => 'Online', 'hybrid' => 'Hybrid'] as $val => $label)
                    <option value="{{ $val }}" {{ old('mode', $event?->mode ?? 'offline') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('mode') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="sm:col-span-2">
            <label for="venue" class="block text-xs font-mono font-bold uppercase mb-1">Lokasi / Platform *</label>
            <input id="venue" type="text" name="venue" value="{{ old('venue', $event?->venue) }}" required placeholder="Contoh: Lab Komputer 3 atau Zoom Meeting" class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">
            @error('venue') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="sm:col-span-2">
            <label for="description" class="block text-xs font-mono font-bold uppercase mb-1">Deskripsi Event *</label>
            <textarea id="description" name="description" rows="4" required placeholder="Jelaskan tema, agenda, dan manfaat event untuk peserta." class="w-full px-3.5 py-2 text-sm bg-white border-2 border-ink focus:outline-none">{{ old('description', $event?->description) }}</textarea>
            @error('description') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="starts_at" class="block text-xs font-mono font-bold uppercase mb-1">Waktu Mulai *</label>
            <input id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', $event?->starts_at?->format('Y-m-d\TH:i')) }}" required class="w-full px-3.5 py-2 text-sm font-mono bg-white border-2 border-ink focus:outline-none">
            @error('starts_at') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="ends_at" class="block text-xs font-mono font-bold uppercase mb-1">Waktu Selesai *</label>
            <input id="ends_at" type="datetime-local" name="ends_at" value="{{ old('ends_at', $event?->ends_at?->format('Y-m-d\TH:i')) }}" required class="w-full px-3.5 py-2 text-sm font-mono bg-white border-2 border-ink focus:outline-none">
            @error('ends_at') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="registration_deadline" class="block text-xs font-mono font-bold uppercase mb-1">Batas Pendaftaran *</label>
            <input id="registration_deadline" type="datetime-local" name="registration_deadline" value="{{ old('registration_deadline', $event?->registration_deadline?->format('Y-m-d\TH:i')) }}" required class="w-full px-3.5 py-2 text-sm font-mono bg-white border-2 border-ink focus:outline-none">
            @error('registration_deadline') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="quota" class="block text-xs font-mono font-bold uppercase mb-1">Kuota Peserta (Opsional)</label>
            <input id="quota" type="number" name="quota" min="1" max="100000" value="{{ old('quota', $event?->quota) }}" placeholder="Kosongkan jika tanpa batas" class="w-full px-3.5 py-2 text-sm font-mono bg-white border-2 border-ink focus:outline-none">
            @error('quota') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="status" class="block text-xs font-mono font-bold uppercase mb-1">Status Event *</label>
            <select id="status" name="status" required class="w-full px-3 py-2 text-xs font-mono font-bold bg-white border-2 border-ink">
                @foreach ($statuses as $st)
                    <option value="{{ $st }}" {{ old('status', $event?->status ?? 'draft') === $st ? 'selected' : '' }}>{{ $statusLabels[$st] }}</option>
                @endforeach
            </select>
            @error('status') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="p-3.5 bg-kraft/25 border-2 border-ink space-y-3">
        <label class="flex items-start gap-2.5 text-xs cursor-pointer">
            <input type="checkbox" name="is_competition" value="1" x-model="competition" class="mt-0.5 w-4 h-4 border-2 border-ink">
            <span><strong>Event kompetisi / hackathon</strong><br><span class="text-ink/70">Aktifkan pengumpulan karya peserta (tautan demo, repository, ZIP opsional) dan penilaian juri.</span></span>
        </label>
        @error('is_competition') <p class="text-xs text-rose-700 font-mono">{{ $message }}</p> @enderror
        <div x-show="competition" x-cloak>
            <label for="submission_deadline" class="block text-xs font-mono font-bold uppercase mb-1">Batas Pengumpulan Karya *</label>
            <input id="submission_deadline" type="datetime-local" name="submission_deadline" value="{{ old('submission_deadline', $event?->submission_deadline?->format('Y-m-d\TH:i')) }}" class="w-full px-3.5 py-2 text-sm font-mono bg-white border-2 border-ink focus:outline-none">
            @error('submission_deadline') <p class="text-xs text-rose-700 font-mono mt-1">{{ $message }}</p> @enderror
            <p class="text-[11px] font-mono text-ink/60 mt-1">Penilaian juri: Inovasi 25% &middot; Fungsionalitas 35% &middot; Kualitas Kode 20% &middot; Presentasi 20%.</p>
        </div>
    </div>

    @unless ($isEdit)
        <p class="text-[11px] font-mono text-ink/70 bg-kraft/25 p-2.5 border border-ink">Kode event (EVT-XXXXXX) dan tautan unik event dibuat otomatis setelah disimpan.</p>
    @endunless

    <div class="flex flex-wrap gap-2 pt-2 border-t-2 border-ink/20">
        <a href="{{ $isEdit ? route('penyelenggara.event.show', $event) : route('penyelenggara.dashboard') }}" class="px-4 py-2 text-xs font-bold bg-white border-2 border-ink">Batal</a>
        <button class="px-4 py-2 text-xs font-bold bg-volt hover:bg-lime-300 border-2 border-ink shadow-hard-sm">{{ $submitLabel }}</button>
    </div>
</form>
