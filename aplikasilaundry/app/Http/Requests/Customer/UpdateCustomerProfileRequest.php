<?php

namespace App\Http\Requests\Customer;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:100'],
            'email'   => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'phone'   => ['required', 'string', 'regex:/^[0-9+\-\s]{7,15}$/'],
            'address' => ['required', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'Nama lengkap wajib diisi.',
            'name.max'         => 'Nama tidak boleh lebih dari 100 karakter.',
            'email.required'   => 'Alamat email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'email.unique'     => 'Email ini sudah digunakan oleh akun lain.',
            'phone.required'   => 'Nomor telepon wajib diisi.',
            'phone.regex'      => 'Format nomor telepon tidak valid (contoh: 0812-3456-7890).',
            'address.required' => 'Alamat penjemputan wajib diisi.',
            'address.max'      => 'Alamat tidak boleh lebih dari 500 karakter.',
        ];
    }
}
