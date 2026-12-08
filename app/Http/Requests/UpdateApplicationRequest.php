<?php

namespace App\Http\Requests;

use App\Models\Application;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApplicationRequest extends FormRequest
{
    protected $errorBag = 'updateApplication';

    public function authorize(): bool
    {
        $user = $this->user();

        return (bool) $user && ($user->isAdmin() || $user->isHeadOfIt());
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name', '')),
            'description' => trim((string) $this->input('description', '')) ?: null,
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Application|null $application */
        $application = $this->route('application');

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('applications', 'name')->ignore($application?->id),
            ],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama aplikasi wajib diisi.',
            'name.max' => 'Nama aplikasi maksimal 100 karakter.',
            'name.unique' => 'Nama aplikasi tersebut sudah terdaftar.',
            'description.max' => 'Deskripsi singkat maksimal 255 karakter.',
        ];
    }
}
