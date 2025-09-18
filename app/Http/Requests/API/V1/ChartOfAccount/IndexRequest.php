<?php

namespace App\Http\Requests\API\V1\ChartOfAccount;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Route;
use InvalidArgumentException;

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
            'is_purchase_payment_account' => 'nullable|sometimes|boolean',
            'length' => 'required_with:page|integer|gte:1',
            'page' => 'required_with:length|integer|gte:1',
        ];
    }

    /**
     *
     * @return void
     * @throws InvalidArgumentException
     */
    public function prepareForValidation(): void
    {
        if ($this->has('is_purchase_payment_account')) {
            $this->merge([
                'is_purchase_payment_account' => filter_var($this->input('is_purchase_payment_account'), FILTER_VALIDATE_BOOLEAN)
            ]);
        }
    }
}
