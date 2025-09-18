<?php

namespace App\Http\Requests\API\V1\Purchase\Order;

use App\Rules\API\V1\User\RoleSupplier;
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
            'order_date' => 'required|date',
            'due_date' => 'required|date',
            'supplier_id' => [
                'required',
                // new RoleSupplier
            ],
            'notes' => 'sometimes',
            'purchase_order_items' => 'required|array',
            'purchase_order_items.*.item_id' => 'required|exists:items,id|exists:prices,item_id',
            'purchase_order_items.*.quantity' => 'required|numeric',
        ];
    }
}
