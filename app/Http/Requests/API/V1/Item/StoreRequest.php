<?php

namespace App\Http\Requests\API\V1\Item;

use App\Enums\Master\ItemType;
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
            'sku' => 'required|unique:items,sku',
            'name' => 'required',
            'alias' => 'nullable',
            'unit' => 'required',
            'type' => [
                'required',
                new Enum(ItemType::class),
            ],
            'safety_stock' => 'required',
            'description' => 'nullable',
        ];
    }
}
