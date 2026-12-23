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
            'estimated_duration' => ['required', 'integer', 'min:1', 'max:365', 'regex:/^[0-9]+$/'],
            'urgency' => ['required', 'string', Rule::in([Ticket::URGENCY_URGEN, Ticket::URGENCY_NON_URGEN])],
            'complexity' => ['required', 'string', Rule::in([
                Ticket::COMPLEXITY_EASY,
                Ticket::COMPLEXITY_MEDIUM,
                Ticket::COMPLEXITY_COMPLEX,
            ])],
            'approval_comment' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function formattedEstimatedDuration(): string
    {
        $days = (int) $this->validated('estimated_duration');

        return "{$days} hari";
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'estimated_duration.required' => 'Jumlah hari estimasi pengerjaan wajib diisi.',
            'estimated_duration.integer' => 'Estimasi pengerjaan hanya boleh diisi angka bulat jumlah hari.',
            'estimated_duration.regex' => 'Estimasi pengerjaan hanya boleh diisi angka bulat jumlah hari.',
            'estimated_duration.min' => 'Estimasi pengerjaan minimal 1 hari.',
            'estimated_duration.max' => 'Estimasi pengerjaan maksimal 365 hari.',
            'urgency.required' => 'Status urgensi wajib dipilih.',
            'urgency.in' => 'Status urgensi tidak valid.',
            'complexity.required' => 'Level complexity wajib dipilih.',
            'complexity.in' => 'Level complexity tidak valid.',
            'approval_comment.max' => 'Komentar persetujuan maksimal 1000 karakter.',
        ];
    }
}
