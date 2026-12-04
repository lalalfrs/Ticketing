<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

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
            'service_category' => ['nullable', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul request tiket wajib diisi.',
            'description.required' => 'Deskripsi permintaan tiket wajib diisi.',
        ];
    }
}
