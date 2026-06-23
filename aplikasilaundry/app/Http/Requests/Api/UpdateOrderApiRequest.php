<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateOrderApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        $rules = [
            'service_id'    => ['sometimes', 'exists:services,id'],
            'weight'        => ['sometimes', 'numeric', 'min:0.1', 'max:100'],
            'pickup_date'   => ['sometimes', 'date'],
            'address'       => ['sometimes', 'string', 'max:500'],
            'note'          => ['nullable', 'string', 'max:500'],
            'total_pieces'  => ['sometimes', 'integer', 'min:0', 'max:1000'],
        ];

        // Hanya admin/employee yang boleh mengubah status dan payment_status
        if (Auth::user()->isAdmin() || Auth::user()->isEmployee()) {
            $rules['status'] = [
                'sometimes',
                'in:pending,waiting_payment,waiting_verification,paid,received,washing,ironing,finished,ready_for_payment,completed,cancelled'
            ];
            $rules['payment_status'] = [
                'sometimes',
                'in:unpaid,paid,verified'
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'service_id.exists'        => 'Layanan yang dipilih tidak valid.',
            'weight.numeric'           => 'Estimasi berat harus berupa angka.',
            'weight.min'               => 'Berat minimal adalah 0.1 Kg.',
            'weight.max'               => 'Berat maksimal adalah 100 Kg.',
            'pickup_date.date'         => 'Format tanggal jemput tidak valid.',
            'address.max'              => 'Alamat tidak boleh lebih dari 500 karakter.',
            'note.max'                 => 'Catatan tidak boleh lebih dari 500 karakter.',
            'status.in'                => 'Status pesanan tidak valid.',
            'payment_status.in'        => 'Status pembayaran tidak valid.',
        ];
    }
}
