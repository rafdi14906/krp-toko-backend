<?php

namespace App\Http\Requests\API\V1\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Route;

class IndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = auth()->user();
        $routeName = Route::currentRouteName();
        return $user->hasAnyRole(['admin', 'root']) && $user->can("{$routeName}.view");
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'length' => 'required_with_all:page|integer|gte:1',
            'page' => 'required_with_all:length|integer|gte:1',
            'search' => 'nullable',
        ];
    }
}
