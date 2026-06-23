<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->role === 'customer';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service_id'    => 'required|exists:services,id',
            'weight'        => 'required|numeric|min:0.1|max:100',
            'pickup_date'   => 'required|date|after_or_equal:today',
            'pickup_address' => 'required|string|max:500',
            'notes'         => 'nullable|string|max:500',
            'payment_type'  => 'required|in:prepaid,postpaid',
            'total_pieces'  => 'nullable|integer|min:1|max:1000',
            'items'         => 'nullable|array',
            'items.*.item_name' => 'required_with:items|string|max:255',
            'items.*.quantity'  => 'required_with:items|integer|min:1|max:100',
        ];
    }

    /**
     * Get the validation error messages in Bahasa Indonesia.
     */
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
            'pickup_address.required'  => 'Alamat penjemputan wajib diisi.',
            'pickup_address.max'       => 'Alamat tidak boleh lebih dari 500 karakter.',
            'notes.max'                => 'Catatan tidak boleh lebih dari 500 karakter.',
            'payment_type.required'    => 'Tipe pembayaran wajib dipilih.',
            'payment_type.in'          => 'Tipe pembayaran tidak valid.',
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

