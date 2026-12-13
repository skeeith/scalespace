<?php

namespace App\Http\Controllers;

use App\Http\Resources\WarehouseCollection;
use App\Repositories\WarehouseRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WarehouseController extends Controller
{
    /**
     * Warehouse repository instance.
     *
     * @var App\Repositories\WarehouseRepository
     */
    protected $warehouseRepository;

    /**
     * Create new instance of warehouse controller.
     *
     * @param WarehouseRepository $warehouseRepository Warehouse repository
     */
    public function __construct(WarehouseRepository $warehouseRepository)
    {
        $this->warehouseRepository = $warehouseRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $warehouses = new WarehouseCollection($this->warehouseRepository->paginateWithFilters(request()));

        if (! $warehouses) {
            return response()->json([
                'message' => 'Failed to retrieve warehouses',
            ], 404);
        }

        return $warehouses;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // fields
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        if (! $warehouse = $this->warehouseRepository->store($request)) {
            return response()->json([
                'message' => 'Failed to saved warehouse',
            ], 500);
        }

        return response()->json([
            'message' => 'Warehouse successfully saved',
            'warehouse' => $warehouse,
        ], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (! $warehouse = $this->warehouseRepository->findOrFail($id)) {
            return response()->json([
                'message' => 'Warehouse does not exist',
            ], 404);
        }

        return response()->json([
            'message' => 'Warehouse successfully retrieve',
            'warehouse' => $warehouse,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            // fields
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        if (! $this->warehouseRepository->update($request, $id)) {
            return response()->json([
                'message' => 'Failed to update warehouse',
            ], 500);
        }

        return response()->json([
            'message' => 'Warehouse successfully updated',
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (! $this->warehouseRepository->findOrFail($id)->delete()) {
            return response()->json([
                'message' => 'Failed to delete warehouse',
            ], 404);
        }

        return response()->json([
            'message' => 'Warehouse successfully deleted',
        ], 200);
    }

    /**
     * Restore the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        if (! $this->warehouseRepository->restore($id)) {
            return response()->json([
                'message' => 'Failed to restore warehouse',
            ], 404);
        }

        return response()->json([
            'message' => 'Warehouse successfully restored',
        ], 200);
    }

    /**
     * Forcefully remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function forceDestroy($id)
    {
        if (! $this->warehouseRepository->forceDestroy($id)) {
            return response()->json([
                'message' => 'Failed to permanently delete warehouse',
            ], 404);
        }

        return response()->json([
            'message' => 'Warehouse successfully deleted permanently',
        ], 200);
    }

    /**
     * Search the specified data from the storage.
     *
     * @param  \Illuminate\Http\Request   $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $warehouses = new WarehouseCollection($this->warehouseRepository->paginateWithFilters(request()));

        if (! $warehouses) {
            return response()->json([
                'message' => 'Failed to retrieve warehouses',
            ], 404);
        }

        return $warehouses;
    }

    /**
     * Get all warehouses
     *
     * @return \Illuminate\Http\Response
     */
    public function all()
    {
        $warehouses = new WarehouseCollection($this->warehouseRepository->allWithFilters(request()));

        if (! $warehouses) {
            return response()->json([
                'message' => 'Failed to retrieve warehouses',
            ], 404);
        }

        return $warehouses;
    }
}
