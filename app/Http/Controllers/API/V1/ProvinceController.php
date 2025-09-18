<?php

namespace App\Http\Controllers\API\V1;

use App\Models\Country;
use App\Services\V1\Regional\ProvinceService;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    protected ProvinceService $provinceService;
    public function __construct(ProvinceService $provinceService)
    {
        $this->provinceService = $provinceService;
    }

    /**
     *
     * @param Request $request
     * @param Country $country
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function indexByCountry(Request $request, Country $country): JsonResponse
    {
        $data = ($this->provinceService)($request->validate([
            'code' => 'nullable',
            'name' => 'nullable',
            'search' => 'nullable',
        ]), $country);
        return $this->success($data);
    }
}
