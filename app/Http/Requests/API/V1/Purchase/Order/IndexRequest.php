<?php

namespace App\Http\Requests\API\V1\Purchase\Order;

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
        // dd($user->hasAnyRole(['operator', 'root']), $user->can("{$routeName}.view"), Route::currentRouteName(), $user);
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
            'page' => 'sometimes|nullable|integer|gte:1',
            'length' => 'sometimes|nullable|integer|gte:1',
            'is_outstanding' => 'sometimes|nullable|boolean',
            'search' => 'sometimes|nullable',
            'supplier_id' => 'sometimes|nullable|exists:contacts,id',
            'status' => 'sometimes|nullable',
        ];
    }

    /**
     *
     * @return void
     * @throws InvalidArgumentException
     */
    public function prepareForValidation(): void
    {
        if ($this->has('is_outstanding')) {
            $this->merge([
                'is_outstanding' => filter_var($this->input('is_outstanding'), FILTER_VALIDATE_BOOLEAN)
            ]);
        }
    }
}
