<?php

namespace App\Http\Controllers\API\V1;

use App\Services\V1\Regional\CountryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    protected CountryService $countryService;
    public function __construct(CountryService $countryService)
    {
        $this->countryService = $countryService;
    }

    /**
     *
     * @param Request $request
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function index(Request $request): JsonResponse
    {
        $data = ($this->countryService)($request->validate([
            'code' => 'nullable',
            'name' => 'nullable',
            'search' => 'nullable',
        ]));
        return $this->success($data);
    }
}
