<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'company' => ['nullable', 'string', 'max:150'],
            'services' => ['nullable', 'array'],
            'services.*' => ['string', 'max:100'],
            'eventScale' => ['nullable', 'string', 'max:50'],
            'event_scale' => ['nullable', 'string', 'max:50'],
            'location' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:20', 'max:3000'],
            'website' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Masukkan nama lengkap minimal 2 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid dengan format kamu@brand.com.',
            'message.required' => 'Ceritakan kebutuhan event atau brief kamu.',
            'message.min' => 'Ceritakan detail brief minimal 20 karakter agar tim kami bisa menyiapkan pertanyaan yang tepat.',
        ];
    }
}
