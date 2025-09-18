<?php

namespace App\Http\Requests\API\V1\Contact;

use App\Enums\Master\ContactIdentityType;
use App\Enums\Master\ContactSaluation;
use App\Models\ContactType;
use App\Repositories\V1\Repository;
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
            'saluation' => [
                'required',
                new Enum(ContactSaluation::class),
            ],
            'name' => 'required',
            'company' => 'nullable',
            'phone' => 'nullable',
            'secondary_phone' => 'nullable',
            'fax' => 'nullable',
            'email' => 'nullable',
            'is_active' => 'nullable|boolean',
            'detail' => 'nullable|array',
            'detail.country_code' => 'nullable|max:50',
            'detail.province_code' => 'nullable|max:50',
            'detail.regency_code' => 'nullable|max:50',
            'detail.district_code' => 'nullable|max:50',
            'detail.village_code' => 'nullable|max:50',
            'detail.address' => 'nullable',
            'detail.identity_type' => [
                'required_with:detail.identity_number',
                new Enum(ContactIdentityType::class),
            ],
            'detail.identity_number' => 'required_with:detail.identity_type',
            'detail.npwp' => 'nullable',
            'types' => 'required|array',
            'types.*.contact_type_id' => 'required',
        ];
    }

    /**
     *
     * @return void
     * @throws InvalidArgumentException
     */
    public function prepareForValidation(): void
    {
        if ($this->has('is_active')) {
            $this->merge([
                'is_active' => filter_var($this->input('is_active'), FILTER_VALIDATE_BOOLEAN)
            ]);
        }
        if ($this->has('types') && $this->types) {
            $this->setContactTypes();
        }
        if ($this->has('detail') && $this->detail) {
            $this->setDetailPayload();
        }
    }

    /**
     * Set request contact_type_id based on code
     * @return void
     */
    private function setContactTypes()
    {
        foreach ($this->types as $key => $type) {
            $contactType = (new Repository(new ContactType))
                ->throw()
                ->show(['code' => $type['code']]);
            $request[$key]['contact_type_id'] = $contactType->id;
        }
        $this->merge([
            'types' => $request,
        ]);
    }

    /**
     * Set detail to null when all fields are empty string
     * @return void
     */
    private function setDetailPayload()
    {
        if (
            !$this->detail['identity_type'] &&
            !$this->detail['identity_number'] &&
            !$this->detail['npwp'] &&
            !$this->detail['country_code'] &&
            !$this->detail['province_code'] &&
            !$this->detail['regency_code'] &&
            !$this->detail['district_code'] &&
            !$this->detail['village_code'] &&
            !$this->detail['address']
        ) {
            $this->merge(['detail' => null]);
        }
    }
}
