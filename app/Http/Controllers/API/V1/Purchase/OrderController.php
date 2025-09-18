<?php

namespace App\Http\Controllers\API\V1\Purchase;

use App\Http\Controllers\API\V1\Controller;
use App\Http\Requests\API\V1\Purchase\Order\IndexRequest;
use App\Http\Requests\API\V1\Purchase\Order\StoreRequest;
use App\Services\V1\Purchase\Order\DeleteService;
use App\Services\V1\Purchase\Order\IndexService;
use App\Services\V1\Purchase\Order\ShowService;
use App\Services\V1\Purchase\Order\StoreService;
use App\Services\V1\Purchase\Order\UpdateService;

class OrderController extends Controller
{
    protected IndexService $indexService;
    protected StoreService $storeService;
    protected ShowService $showService;
    protected UpdateService $updateService;
    protected DeleteService $deleteService;
    public function __construct(
        IndexService $indexService,
        StoreService $storeService,
        ShowService $showService,
        UpdateService $updateService,
        DeleteService $deleteService,
    )
    {
        $this->indexService = $indexService;
        $this->storeService = $storeService;
        $this->showService = $showService;
        $this->updateService = $updateService;
        $this->deleteService = $deleteService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(IndexRequest $request)
    {
        $data = ($this->indexService)($request->validated());
        if (isset($request['length'])) {
            return $this->setPagination($data['meta'])->success($data['items']);
        } else {
            return $this->success($data);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = ($this->storeService)($request->validated());
        return $this->success($data,  201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = ($this->showService)(['id' => $id]);
        return $this->success($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreRequest $request, string $id)
    {
        $data = ($this->updateService)($request->validated(), ['id' => $id]);
        return $this->success($data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        ($this->deleteService)(['id' => $id]);
        return $this->success(null, 204);
    }
}
