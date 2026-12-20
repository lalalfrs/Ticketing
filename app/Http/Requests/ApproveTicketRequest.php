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
            'complexity' => ['required', 'string', Rule::in([
                Ticket::COMPLEXITY_EASY,
                Ticket::COMPLEXITY_MEDIUM,
                Ticket::COMPLEXITY_COMPLEX,
            ])],
            'approval_comment' => ['nullable', 'string', 'max:1000'],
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
            'complexity.required' => 'Level complexity wajib dipilih.',
            'complexity.in' => 'Level complexity tidak valid.',
            'approval_comment.max' => 'Komentar persetujuan maksimal 1000 karakter.',
        ];
    }
}
