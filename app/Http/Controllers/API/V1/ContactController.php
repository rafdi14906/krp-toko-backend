<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\API\V1\Controller;
use App\Http\Requests\API\V1\Contact\IndexRequest;
use App\Http\Requests\API\V1\Contact\StoreRequest;
use App\Services\V1\Contact\DeleteService;
use App\Services\V1\Contact\IndexService;
use App\Services\V1\Contact\ShowService;
use App\Services\V1\Contact\StoreService;
use App\Services\V1\Contact\UpdateService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    protected IndexService $indexService;
    protected ShowService $showService;
    protected StoreService $storeService;
    protected UpdateService $updateService;
    protected DeleteService $deleteService;
    public function __construct(
        IndexService $indexService,
        ShowService $showService,
        StoreService $storeService,
        UpdateService $updateService,
        DeleteService $deleteService
    )
    {
        $this->indexService = $indexService;
        $this->showService = $showService;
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
        return $this->success($data);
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
