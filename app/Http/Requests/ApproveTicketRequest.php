<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApproveTicketRequest extends FormRequest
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
            'estimated_duration' => ['required', 'string', 'max:100'],
            'urgency' => ['required', 'string', Rule::in([Ticket::URGENCY_URGEN, Ticket::URGENCY_NON_URGEN])],
            'flexibility' => ['required', 'string', Rule::in([
                Ticket::FLEXIBILITY_EASY,
                Ticket::FLEXIBILITY_MEDIUM,
                Ticket::FLEXIBILITY_FLEKSIBLE,
            ])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'estimated_duration.required' => 'Waktu estimasi pengerjaan wajib ditetapkan.',
            'urgency.required' => 'Status urgensi wajib dipilih.',
            'urgency.in' => 'Status urgensi tidak valid.',
            'flexibility.required' => 'Tingkat fleksibilitas wajib dipilih.',
            'flexibility.in' => 'Tingkat fleksibilitas tidak valid.',
        ];
    }
}
