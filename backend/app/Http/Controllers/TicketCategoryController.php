<?php

namespace App\Http\Controllers;

use App\Models\TicketCategory;
use App\Http\Resources\TicketCategoryResource;
use App\Http\Requests\SaveTicketCategoryRequest;
use App\Http\Requests\DeleteTicketCategoryRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Filter\TicketCategoryFilter;

class TicketCategoryController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index(TicketCategoryFilter $filter, Request $request): JsonResponse
    {
        $categories = TicketCategory::with(['creator'])
            ->filter($filter)
            ->paginate($this->pagination, ['*'], 'page', $request['page']);

        return $this->successResponse(
            TicketCategoryResource::collection($categories)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaveTicketCategoryRequest $request): JsonResponse
    {

        $validated = $request->validated();

        // For now, we'll use a default user. In a real app, this would come from auth
        $validated['created_by'] = 1; // Default to first user

        $ticketCategory = TicketCategory::create($validated);

        return $this->successResponse(
            new TicketCategoryResource($ticketCategory->load('creator')),
            'Category created successfully',
            201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(TicketCategory $ticketCategory): JsonResponse
    {
        $ticketCategory->load(['creator', 'tickets']);

        return $this->successResponse(
            new TicketCategoryResource($ticketCategory)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SaveTicketCategoryRequest $request, TicketCategory $ticketCategory): JsonResponse
    {
        $ticketCategory->update($request->validated());
        return $this->successResponse(
            new TicketCategoryResource($ticketCategory->load('creator')),
            'Category updated successfully'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeleteTicketCategoryRequest $request, TicketCategory $ticketCategory): JsonResponse
    {
        $ticketCategory->delete();

        return $this->successResponse(
            null,
            'Category deleted successfully'
        );
    }
}
