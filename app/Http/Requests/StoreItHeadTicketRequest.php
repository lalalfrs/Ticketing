<?php

namespace App\Http\Requests;

use App\Models\Application;
use App\Models\Ticket;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreItHeadTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isHeadOfIt();
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service_category' => ['required', 'string', Rule::in(Ticket::CATEGORIES)],
            'title' => ['required', 'string', 'max:255'],
            'application_id' => [
                'required',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($value === Ticket::NEW_SYSTEM_APPLICATION_VALUE) {
                        if ($this->input('service_category') !== Ticket::CATEGORY_PENAMBAHAN_APLIKASI) {
                            $fail('Opsi Pengajuan Sistem/Website Baru hanya berlaku untuk kategori Penambahan Aplikasi/Sistem Baru.');
                        }

                        return;
                    }

                    if (! is_numeric($value) || (string) (int) $value !== trim((string) $value)) {
                        $fail('Aplikasi yang dipilih tidak ditemukan.');

                        return;
                    }

                    if (! Application::query()->whereKey((int) $value)->exists()) {
                        $fail('Aplikasi yang dipilih tidak ditemukan.');
                    }
                },
            ],
            'description' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array{application_id: int|null, application_name: string}
     */
    public function resolvedApplicationAttributes(): array
    {
        $selected = $this->validated('application_id');

        if ($selected === Ticket::NEW_SYSTEM_APPLICATION_VALUE) {
            return [
                'application_id' => null,
                'application_name' => Ticket::NEW_SYSTEM_APPLICATION_NAME,
            ];
        }

        $application = Application::query()->findOrFail((int) $selected);

        return [
            'application_id' => $application->id,
            'application_name' => $application->name,
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'service_category.required' => 'Kategori ticket wajib dipilih.',
            'service_category.in' => 'Kategori ticket yang dipilih tidak valid.',
            'title.required' => 'Judul request ticket wajib diisi.',
            'title.max' => 'Judul request ticket maksimal 255 karakter.',
            'application_id.required' => 'Web atau sistem yang dituju wajib dipilih.',
            'description.required' => 'Deskripsi permintaan ticket wajib diisi.',
            'description.max' => 'Deskripsi permintaan maksimal 2000 karakter.',
        ];
    }
}
