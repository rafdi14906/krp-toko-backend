<?php

namespace App\Http\Controllers\API\V1\Purchase;

use App\Http\Controllers\API\V1\Controller;
use App\Http\Requests\API\V1\Purchase\Payment\StoreRequest;
use App\Services\V1\Purchase\Payment\StoreService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected StoreService $storeService;
    public function __construct(
        StoreService $storeService
    )
    {
        $this->storeService = $storeService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
