<?php

namespace App\Http\Controllers;

use App\Http\Resources\BranchCollection;
use App\Repositories\BranchRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BranchController extends Controller
{
    /**
     * Branch repository instance.
     *
     * @var App\Repositories\BranchRepository
     */
    protected $branchRepository;

    /**
     * Create new instance of branch controller.
     *
     * @param BranchRepository  $branchRepository  branch repository
     */
    public function __construct(BranchRepository $branchRepository)
    {
        $this->branchRepository = $branchRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return new BranchCollection($this->branchRepository->paginateWithFilters(request()));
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

        if (! $branch = $this->branchRepository->store($request)) {
            return response()->json([
                'message' => 'Failed to saved branch',
            ], 500);
        }

        return response()->json([
            'message' => 'Branch successfully saved',
            'branch' => $branch,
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
        if (! $branch = $this->branchRepository->findOrFail($id)) {
            return response()->json([
                'message' => 'Branch does not exist',
            ], 404);
        }

        return response()->json([
            'message' => 'Branch successfully retrieve',
            'branch' => $branch,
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

        if (! $this->branchRepository->update($request, $id)) {
            return response()->json([
                'message' => 'Failed to update branch',
            ], 500);
        }

        return response()->json([
            'message' => 'Branch successfully updated',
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
        if (! $this->branchRepository->findOrFail($id)->delete()) {
            return response()->json([
                'message' => 'Failed to delete branch',
            ], 404);
        }

        return response()->json([
            'message' => 'Branch successfully deleted',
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
        if (! $this->branchRepository->restore($id)) {
            return response()->json([
                'message' => 'Failed to restore branch',
            ], 404);
        }

        return response()->json([
            'message' => 'Branch successfully restored',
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
        if (! $this->branchRepository->forceDestroy($id)) {
            return response()->json([
                'message' => 'Failed to permanently delete branch',
            ], 404);
        }

        return response()->json([
            'message' => 'Branch successfully deleted permanently',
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
        $branches = new BranchCollection($this->branchRepository->paginateWithFilters($request));

        if (! $branches) {
            return response()->json([
                'message' => 'Failed to retrieve branches',
            ], 404);
        }

        return $branches;
    }

    /**
     * Get all branches
     *
     * @return \Illuminate\Http\Response
     */
    public function all()
    {
        $branches = new BranchCollection($this->branchRepository->allWithFilters(request()));

        if (! $branches) {
            return response()->json([
                'message' => 'Failed to retrieve branches',
            ], 404);
        }

        return $branches;
    }
}
