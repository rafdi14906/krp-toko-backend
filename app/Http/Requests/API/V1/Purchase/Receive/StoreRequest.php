<?php

namespace App\Http\Requests\API\V1\Purchase\Receive;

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
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'order_date' => 'required|date',
            'notes' => 'nullable|sometimes',
            'receive_order_items' => 'required|array',
            'receive_order_items.*.purchase_order_item_id' => 'required|exists:purchase_order_items,id',
            'receive_order_items.*.quantity' => 'required|numeric',
        ];
    }
}
