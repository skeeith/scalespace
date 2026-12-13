<?php

namespace App\Http\Controllers;

use App\Http\Resources\BusinessCollection;
use App\Repositories\BusinessRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BusinessController extends Controller
{
    /**
     * Business repository instance.
     *
     * @var App\Repositories\BusinessRepository
     */
    protected $businessRepository;

    /**
     * Create new instance of business controller.
     *
     * @param BusinessRepository $businessRepository Business repository
     */
    public function __construct(BusinessRepository $businessRepository)
    {
        $this->businessRepository = $businessRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $businesses = new BusinessCollection($this->businessRepository->paginateWithFilters(request()));

        if (! $businesses) {
            return response()->json([
                'message' => 'Failed to retrieve businesses',
            ], 404);
        }

        return $businesses;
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

        if (! $business = $this->businessRepository->store($request)) {
            return response()->json([
                'message' => 'Failed to saved business',
            ], 500);
        }

        return response()->json([
            'message' => 'Business successfully saved',
            'business' => $business,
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
        if (! $business = $this->businessRepository->findOrFail($id)) {
            return response()->json([
                'message' => 'Business does not exist',
            ], 404);
        }

        return response()->json([
            'message' => 'Business successfully retrieve',
            'business' => $business,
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

        if (! $this->businessRepository->update($request, $id)) {
            return response()->json([
                'message' => 'Failed to update business',
            ], 500);
        }

        return response()->json([
            'message' => 'Business successfully updated',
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
        if (! $this->businessRepository->findOrFail($id)->delete()) {
            return response()->json([
                'message' => 'Failed to delete business',
            ], 404);
        }

        return response()->json([
            'message' => 'Business successfully deleted',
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
        if (! $this->businessRepository->restore($id)) {
            return response()->json([
                'message' => 'Failed to restore business',
            ], 404);
        }

        return response()->json([
            'message' => 'Business successfully restored',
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
        if (! $this->businessRepository->forceDestroy($id)) {
            return response()->json([
                'message' => 'Failed to permanently delete business',
            ], 404);
        }

        return response()->json([
            'message' => 'Business successfully deleted permanently',
        ], 200);
    }

    /**
     * Search the specified data from the storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $businesses = new BusinessCollection($this->businessRepository->search(request()));

        if (! $businesses) {
            return response()->json([
                'message' => 'Failed to retrieve businesses',
            ], 404);
        }

        return $businesses;
    }

    /**
     * Retrieve all businesses.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getAllBusinesses(Request $request)
    {
        return new BusinessCollection($this->businessRepository->allWithFilters($request));
    }
}
