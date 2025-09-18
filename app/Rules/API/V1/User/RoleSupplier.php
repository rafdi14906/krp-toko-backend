<?php

namespace App\Rules\API\V1\User;

use App\Repositories\V1\ContactRepository;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RoleSupplier implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $supplierId = request()->get('supplier_id');
        $supplier = app(ContactRepository::class)->show(['id' => $supplierId, 'type' => 'supplier']);
        if (!$supplier) {
            $fail('The :attribute is not valid');
        }
    }
}
