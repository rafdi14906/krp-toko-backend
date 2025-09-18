<?php

namespace App\Http\Requests\API\V1\Sales\Order;

use App\Enums\Master\DiscountType;
use App\Rules\API\V1\User\RoleSupplier;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rules\Enum;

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
            'customer_id' => [
                'required',
            ],
            'price_inc_tax' => 'required|boolean',
            'notes' => 'sometimes',
            'sales_order_items' => 'required|array',
            'sales_order_items.*.item_id' => 'required|exists:items,id|exists:prices,item_id',
            'sales_order_items.*.tax_id' => 'required|exists:tax_policies,id',
            'sales_order_items.*.quantity' => 'required|numeric',
            'sales_order_items.*.price' => 'required|numeric',
            'sales_order_items.*.discount_type' => [
                'required',
                new Enum(DiscountType::class),
            ],
            'sales_order_items.*.discount_value' => 'required|numeric',
        ];
    }
}
