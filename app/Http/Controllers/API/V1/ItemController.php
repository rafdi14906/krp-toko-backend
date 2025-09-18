<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Requests\API\V1\Item\IndexRequest;
use App\Http\Requests\API\V1\Item\StoreRequest;
use App\Http\Requests\API\V1\Item\UpdateRequest;
use App\Services\V1\Item\DeleteService;
use App\Services\V1\Item\IndexService;
use App\Services\V1\Item\StoreService;
use App\Services\V1\Item\UpdateService;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    protected IndexService $indexService;
    protected StoreService $storeService;
    protected UpdateService $updateService;
    protected DeleteService $deleteService;
    public function __construct(
        IndexService $indexService,
        StoreService $storeService,
        UpdateService $updateService,
        DeleteService $deleteService
    )
    {
        $this->indexService = $indexService;
        $this->storeService = $storeService;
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
        return $this->success($data, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, int $id)
    {
        $data = ($this->updateService)($request->validated(), ['id' => $id]);
        return $this->success($data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        ($this->deleteService)(['id' => $id]);
        return $this->success(null, 204);
    }
}
