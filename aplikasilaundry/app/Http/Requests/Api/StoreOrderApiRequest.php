<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreOrderApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        $rules = [
            'service_id'    => ['required', 'exists:services,id'],
            'weight'        => ['required', 'numeric', 'min:0.1', 'max:100'],
            'pickup_date'   => ['required', 'date', 'after_or_equal:today'],
            'address'       => ['required', 'string', 'max:500'],
            'note'          => ['nullable', 'string', 'max:500'],
            'payment_type'  => ['required', 'in:prepaid,postpaid'],
            'total_pieces'  => ['nullable', 'integer', 'min:0', 'max:1000'],
            'items'         => ['nullable', 'array'],
            'items.*.item_name' => ['required_with:items', 'string', 'max:255'],
            'items.*.quantity'  => ['required_with:items', 'integer', 'min:1', 'max:100'],
            'items.*.notes'     => ['nullable', 'string', 'max:255'],
        ];

        // Hanya admin/employee yang boleh mendaftarkan order atas nama customer_id lain
        if (Auth::user()->isAdmin() || Auth::user()->isEmployee()) {
            $rules['customer_id'] = ['required', 'exists:customers,id'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'service_id.required'      => 'Layanan laundry wajib dipilih.',
            'service_id.exists'        => 'Layanan yang dipilih tidak valid.',
            'weight.required'          => 'Estimasi berat wajib diisi.',
            'weight.numeric'           => 'Estimasi berat harus berupa angka.',
            'weight.min'               => 'Berat minimal adalah 0.1 Kg.',
            'weight.max'               => 'Berat maksimal adalah 100 Kg.',
            'pickup_date.required'     => 'Tanggal jemput wajib diisi.',
            'pickup_date.date'         => 'Format tanggal jemput tidak valid.',
            'pickup_date.after_or_equal' => 'Tanggal jemput tidak boleh sebelum hari ini.',
            'address.required'         => 'Alamat penjemputan wajib diisi.',
            'address.max'              => 'Alamat tidak boleh lebih dari 500 karakter.',
            'note.max'                 => 'Catatan tidak boleh lebih dari 500 karakter.',
            'payment_type.required'    => 'Tipe pembayaran wajib dipilih.',
            'payment_type.in'          => 'Tipe pembayaran tidak valid.',
            'customer_id.required'     => 'ID Pelanggan wajib ditentukan.',
            'customer_id.exists'       => 'Pelanggan tidak valid.',
            'items.*.item_name.required_with' => 'Nama pakaian wajib diisi.',
            'items.*.item_name.string'        => 'Nama pakaian harus berupa teks.',
            'items.*.item_name.max'           => 'Nama pakaian tidak boleh lebih dari 255 karakter.',
            'items.*.quantity.required_with'  => 'Jumlah pakaian wajib diisi.',
            'items.*.quantity.integer'        => 'Jumlah pakaian harus berupa angka bulat.',
            'items.*.quantity.min'            => 'Jumlah pakaian minimal 1.',
            'items.*.quantity.max'            => 'Jumlah pakaian maksimal 100.',
        ];
    }
}
