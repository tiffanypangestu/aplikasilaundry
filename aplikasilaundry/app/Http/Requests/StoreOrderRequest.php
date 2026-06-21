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
        ];
    }
}

