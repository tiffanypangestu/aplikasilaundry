<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateCustomerApiRequest extends FormRequest
{
    /**
     * Hanya customer yang login sebagai dirinya sendiri,
     * atau Admin yang boleh update profil customer.
     */
    public function authorize(): bool
    {
        $user   = $this->user();
        $target = $this->route('id') ?? $this->route('customer'); // customer ID dari route

        if ($user->isAdmin()) {
            return true;
        }

        // Customer hanya boleh update profilnya sendiri
        if ($user->isCustomer() && $user->customer) {
            return (int) $user->customer->id === (int) $target;
        }

        return false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // ── Informasi Akun (User) ─────────────────────────────────
            'name'    => ['sometimes', 'string', 'max:255'],
            'phone'   => ['sometimes', 'string', 'regex:/^(08|\+628)[0-9]{7,11}$/', 'max:15'],

            // ── Informasi Profil Customer ─────────────────────────────
            'address' => ['sometimes', 'string', 'max:500'],

            // ── Ganti Password (opsional) ─────────────────────────────
            'current_password'      => ['required_with:new_password', 'string'],
            'new_password'          => ['sometimes', 'nullable', 'confirmed',
                                        Password::min(8)->letters()->numbers()],
            'new_password_confirmation' => ['required_with:new_password', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.max'                          => 'Nama maksimal 255 karakter.',
            'phone.regex'                       => 'Format nomor telepon tidak valid. Gunakan: 08xxxxxxxxxx.',
            'address.max'                       => 'Alamat maksimal 500 karakter.',
            'current_password.required_with'    => 'Password saat ini wajib diisi jika ingin mengganti password.',
            'new_password.confirmed'            => 'Konfirmasi password baru tidak cocok.',
            'new_password.min'                  => 'Password baru minimal 8 karakter.',
        ];
    }
}
