<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UploadPaymentApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'order_id'         => ['required', 'exists:orders,id'],
            'payment_method'   => ['required', 'in:cash,bank_transfer,qris,ewallet'],
            'proof_of_payment' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'order_id.required'         => 'ID pesanan wajib ditentukan.',
            'order_id.exists'           => 'ID pesanan tidak valid.',
            'payment_method.required'   => 'Metode pembayaran wajib dipilih.',
            'payment_method.in'         => 'Metode pembayaran tidak valid.',
            'proof_of_payment.required' => 'Bukti pembayaran wajib diupload.',
            'proof_of_payment.image'    => 'Bukti pembayaran harus berupa gambar.',
            'proof_of_payment.mimes'    => 'Format gambar yang diperbolehkan: JPG, JPEG, PNG, WEBP.',
            'proof_of_payment.max'      => 'Ukuran gambar maksimal adalah 2 MB.',
        ];
    }
}
