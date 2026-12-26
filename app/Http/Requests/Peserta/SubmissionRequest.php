<?php

namespace App\Http\Requests\Peserta;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPeserta() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'live_url' => ['required', 'url', 'max:500', Rule::in($this->safeUrls())],
            'repo_url' => ['required', 'url', 'max:500', Rule::in($this->safeUrls())],
            'zip_file' => ['nullable', 'file', 'mimes:zip', 'max:10240'], // 10 MB
        ];
    }

    /** Terima hanya http/https (Blade juga pakai {{ }} dan rel=noopener). */
    private function safeUrls(): array
    {
        return array_filter(
            [$this->input('live_url'), $this->input('repo_url')],
            fn ($u) => is_string($u) && preg_match('#^https?://#i', $u)
        );
    }

    public function messages(): array
    {
        return [
            'live_url.in' => 'Link demo harus diawali http:// atau https://.',
            'repo_url.in' => 'Link repository harus diawali http:// atau https://.',
            'zip_file.mimes' => 'File harus berformat .zip.',
            'zip_file.max' => 'Ukuran ZIP maksimal 10 MB.',
        ];
    }
}
