<?php

namespace App\Http\Requests\API\V1\Contact;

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
            'has_outstanding_po' => 'nullable|boolean',
            'type' => 'nullable',
            'length' => 'sometimes|integer|gte:1',
            'page' => 'sometimes|nullable|integer|gte:1',
        ];
    }

    /**
     *
     * @return void
     * @throws InvalidArgumentException
     */
    public function prepareForValidation(): void
    {
        if ($this->has('has_outstanding_po')) {
            $this->merge([
                'has_outstanding_po' => filter_var($this->input('has_outstanding_po'), FILTER_VALIDATE_BOOLEAN)
            ]);
        }
    }
}
