<?php

namespace App\Http\Controllers;

use App\Http\Resources\CostCenterCollection;
use App\Repositories\CostCenterRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CostCenterController extends Controller
{
    /**
     * Cost center repository instance.
     *
     * @var App\Repositories\CostCenterRepository
     */
    protected $costCenterRepository;

    /**
     * Create new instance of cost center controller.
     *
     * @param CostCenterRepository $costCenterRepository Cost center repository
     */
    public function __construct(CostCenterRepository $costCenterRepository)
    {
        $this->costCenterRepository = $costCenterRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $costCenters = new CostCenterCollection($this->costCenterRepository->paginateWithFilters(request()));

        if (! $costCenters) {
            return response()->json([
                'message' => 'Failed to retrieve cost centers'
            ], 400);
        }

        return $costCenters;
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
                'errors' => $validator->errors()
            ], 400);
        }

        if (! $costCenter = $this->costCenterRepository->store($request)) {
            return response()->json([
                'message' => 'Failed to saved cost center'
            ], 500);
        }

        return response()->json([
            'message' => 'Cost center successfully saved',
            'cost_center' => $costCenter
        ], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (! $costCenter = $this->costCenterRepository->findOrFail($id, ['journalEntries'])) {
            return response()->json([
                'message' => 'Cost center does not exist'
            ], 400);
        }

        return response()->json([
            'message' => 'Cost center successfully retrieve',
            'cost_center' => $costCenter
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
                'errors' => $validator->errors()
            ], 400);
        }

        if (! $this->costCenterRepository->update($request, $id)) {
            return response()->json([
                'message' => 'Failed to update cost center'
            ], 500);
        }

        return response()->json([
            'message' => 'Cost center successfully updated'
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
        if (! $this->costCenterRepository->destroy($id)) {
            return response()->json([
                'message' => 'Failed to delete cost center'
            ], 400);
        }

        return response()->json([
            'message' => 'Cost center successfully deleted'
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
        if (! $this->costCenterRepository->restore($id)) {
            return response()->json([
                'message' => 'Failed to restore cost center'
            ], 400);
        }

        return response()->json([
            'message' => 'Cost center successfully restored'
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
        if (! $this->costCenterRepository->forceDestroy($id)) {
            return response()->json([
                'message' => 'Failed to permanently delete cost center'
            ], 400);
        }

        return response()->json([
            'message' => 'Cost center successfully deleted permanently'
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
        $costCenters = new CostCenterCollection($this->costCenterRepository->paginateWithFilters(request()));

        if (! $costCenters) {
            return response()->json([
                'message' => 'Failed to retrieve cost centers'
            ], 400);
        }

        return $costCenters;
    }
}
