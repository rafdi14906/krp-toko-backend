<?php

namespace App\Http\Requests\API\V1\Purchase\Payment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Route;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = auth()->user();
        $routeName = Route::currentRouteName();
        return $user->hasAnyRole(['admin', 'root']) && $user->can("{$routeName}");
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'payment_date' => 'required|date',
            'chart_of_account_id' => 'required|exists:chart_of_accounts,id',
            'notes' => 'nullable|sometimes',
            'payments' => 'required|array',
            'payments.*.purchase_order_id' => 'required|exists:purchase_orders,id',
            'payments.*.amount' => 'required|numeric',
        ];
    }
}
