<?php

namespace App\Http\Controllers\API\V1\Purchase;

use App\Http\Controllers\API\V1\Controller;
use App\Http\Requests\API\V1\Purchase\Order\Item\StoreRequest;
use App\Services\V1\Purchase\OrderItem\StoreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Illuminate\Contracts\Container\BindingResolutionException;

class OrderItemController extends Controller
{
    protected StoreService $storeService;
    public function __construct(
        StoreService $storeService
    )
    {
        $this->storeService = $storeService;
    }

    /**
     *
     * @param StoreRequest $request
     * @param int $id
     * @return JsonResponse
     * @throws ValidationException
     * @throws InvalidArgumentException
     * @throws BindingResolutionException
     */
    public function store(StoreRequest $request, int $id)
    {
        $data = ($this->storeService)($request->validated(), $id);
        return $this->success($data, 201);
    }
}