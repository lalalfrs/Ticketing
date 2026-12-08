<?php

namespace App\Http\Requests;

use App\Models\Ticket;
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
            'application_id' => ['required', 'integer', Rule::exists('applications', 'id')],
            'description' => ['required', 'string', 'max:2000'],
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
            'application_id.required' => 'Aplikasi terkait wajib dipilih.',
            'application_id.exists' => 'Aplikasi yang dipilih tidak ditemukan.',
            'description.required' => 'Deskripsi permintaan ticket wajib diisi.',
            'description.max' => 'Deskripsi permintaan maksimal 2000 karakter.',
        ];
    }
}
