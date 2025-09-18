<?php

namespace App\Http\Requests\API\V1\Purchase\Order\Item;

use App\Enums\Action;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = auth()->user();
        $routeName = Route::currentRouteName();
        $explodedRoute = explode('.', $routeName);
        $explodedRouteLength = count($explodedRoute);
        $routeAction = collect(Action::cases())->pluck('value');
        if (in_array($explodedRoute[$explodedRouteLength - 1], $routeAction->toArray())) {
            unset($explodedRoute[$explodedRouteLength - 2]); // set route name to parent
            $routeName = implode('.', $explodedRoute);
        }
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
            'item_id' => [
                'required',
                Rule::unique('purchase_order_items')->where(function ($query) {
                    return $query->where('item_id', $this->input('item_id'))
                                 ->where('purchase_order_id', request()->segment(5) ?? 0);
                }),
                'exists:prices,item_id',
            ],
            'quantity' => 'required|numeric',
        ];
    }
}
