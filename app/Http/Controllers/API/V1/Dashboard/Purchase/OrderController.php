<?php

namespace App\Http\Controllers\API\V1\Dashboard\Purchase;

use App\Http\Controllers\API\V1\Controller;
use App\Services\V1\Dashboard\Purchase\Order\SummaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Container\BindingResolutionException;

class OrderController extends Controller
{
    protected SummaryService $summaryService;
    public function __construct(
        SummaryService $summaryService
    )
    {
        $this->summaryService = $summaryService;
    }

    /**
     *
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function summary()
    {
        $data = ($this->summaryService)();
        return $this->success($data);
    }
}
