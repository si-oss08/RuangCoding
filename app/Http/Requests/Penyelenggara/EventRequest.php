<?php

namespace App\Http\Requests\Penyelenggara;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPenyelenggara() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(Event::CATEGORIES)],
            'mode' => ['required', Rule::in(Event::MODES)],
            'venue' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:5000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'registration_deadline' => ['required', 'date', 'before_or_equal:starts_at'],
            'quota' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'status' => ['required', Rule::in($this->allowedStatuses())],
            'is_competition' => ['sometimes', 'boolean'],
            'submission_deadline' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->boolean('is_competition') && blank($this->input('submission_deadline'))) {
                $validator->errors()->add('submission_deadline', 'Batas pengumpulan karya wajib diisi untuk event kompetisi.');
            }
        });
    }

    private function allowedStatuses(): array
    {
        return $this->route('event') ? Event::STATUSES : ['draft', 'published'];
    }

    public function messages(): array
    {
        return [
            'registration_deadline.before_or_equal' => 'Batas pendaftaran harus sebelum atau sama dengan waktu mulai event.',
            'ends_at.after' => 'Waktu selesai harus setelah waktu mulai event.',
            'submission_deadline.after_or_equal' => 'Batas pengumpulan karya tidak boleh sebelum event dimulai.',
        ];
    }
}
