<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'weight' => 'required|numeric|min:0.1',
            'pickup_date' => 'nullable|date',
            'address' => 'required|string|max:500',
            'note' => 'nullable|string|max:500',
            'status' => 'required|in:pending,waiting_payment,waiting_verification,paid,received,washing,ironing,finished,ready_for_payment,completed,cancelled',
            'payment_status' => 'required|in:unpaid,pending,paid,failed',
            'payment_type' => 'required|in:prepaid,postpaid',
        ];
    }
}
