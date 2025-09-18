<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Requests\API\V1\ChartOfAccount\IndexRequest;
use App\Services\V1\ChartOfAccount\IndexService;
use Illuminate\Http\Request;

class ChartOfAccountController extends Controller
{
    protected IndexService $indexService;
    public function __construct(
        IndexService $indexService
    )
    {
        $this->indexService = $indexService;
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
