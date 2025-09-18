<?php

namespace App\Http\Controllers\API\V1;

use App\Models\Country;
use App\Models\Province;
use App\Services\V1\Regional\RegencyService;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegencyController extends Controller
{
    protected RegencyService $regencyService;
    public function __construct(RegencyService $regencyService)
    {
        $this->regencyService = $regencyService;
    }

    /**
     *
     * @param Request $request
     * @param Country $country
     * @param Province $province
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function indexByProvince(
        Request $request,
        Country $country,
        Province $province
    ): JsonResponse
    {
        $data = ($this->regencyService)($request->validate([
            'code' => 'nullable',
            'name' => 'nullable',
            'search' => 'nullable',
        ]), $province);
        return $this->success($data);
    }
}
