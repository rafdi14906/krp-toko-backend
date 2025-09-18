<?php

namespace App\Rules\API\V1\User;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RoleOperator implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $userId = request()->get('operator_id');
        $user = User::find($userId);
        if (!$user || !$user->hasAnyRole(['operator', 'root'])) {
            $fail('The :attribute is not valid');
        }
    }
}
