<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ticket_id' => [
                'required',
                'integer',
                Rule::exists('tickets', 'id')->where('status', Ticket::STATUS_IN_PROGRESS),
            ],
            'message' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ticket_id.required' => 'Pilih projek yang belum ditindaklanjuti terlebih dahulu.',
            'ticket_id.exists' => 'Projek yang dipilih tidak ditemukan atau sudah berstatus selesai.',
            'message.required' => 'Pesan notifikasi wajib diisi.',
            'message.max' => 'Pesan notifikasi maksimal 1000 karakter.',
        ];
    }
}
