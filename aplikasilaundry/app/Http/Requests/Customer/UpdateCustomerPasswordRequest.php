<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateCustomerPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password'         => [
                'required',
                'confirmed',
                Password::min(8)->letters()->mixedCase()->numbers(),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required'       => 'Password saat ini wajib diisi.',
            'current_password.current_password'=> 'Password saat ini tidak cocok.',
            'password.required'               => 'Password baru wajib diisi.',
            'password.confirmed'              => 'Konfirmasi password tidak cocok.',
            'password.min'                    => 'Password minimal 8 karakter.',
        ];
    }
}
