<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use App\Trait\ApiResponse;

class BranchController extends Controller
{
    use ApiResponse;

    /**
     * Display all branches
     * GET /api/v1/branch
     * SUPER_ADMIN only
     */
    public function index()
    {
        $branches = Branch::latest()->get();
        return $this->success($branches, 'Branches fetched');
    }

    /**
     * Store a newly created branch
     * POST /api/v1/branch
     * SUPER_ADMIN only
     */
    public function store(Request $request)
    {
        $this->authorize('create', Branch::class);

        $request->validate([
            'name'     => 'required|string|max:255',
            'code'     => 'required|string|max:50|unique:branches,code',
            'location' => 'nullable|string|max:255',
        ]);

        $branch = Branch::create($request->only([
            'name',
            'code',
            'location'
        ]));

        return $this->success($branch, 'Branch created successfully', 201);
    }

    /**
     * Display the specified branch
     * GET /api/v1/branch/{branch}
     */
    public function show(Branch $branch)
    {
        return $this->success($branch, 'Branch details fetched');
    }

    /**
     * Update the specified branch
     * PATCH /api/v1/branch/{branch}
     * SUPER_ADMIN only
     */
    public function update(Request $request, Branch $branch)
    {
        $this->authorize('update', $branch);

        $request->validate([
            'name'     => 'sometimes|string|max:255',
            'code'     => 'sometimes|string|max:50|unique:branches,code,' . $branch->id,
            'location' => 'nullable|string|max:255',
        ]);

        $branch->update($request->only([
            'name',
            'code',
            'location'
        ]));

        return $this->success($branch, 'Branch updated successfully');
    }

    /**
     * Remove the specified branch
     * DELETE /api/v1/branch/{branch}
     * SUPER_ADMIN only
     */
    public function destroy(Branch $branch)
    {
        $this->authorize('delete', $branch);

        $branch->delete();

        return $this->success(null, 'Branch deleted successfully');
    }
}
