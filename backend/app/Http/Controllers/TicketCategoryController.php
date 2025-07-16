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

        // Get the first user or create one if none exists
        $user = \App\Models\User::first();
        if (!$user) {
            $user = \App\Models\User::factory()->create();
        }
        
        $validated['created_by'] = $user->id;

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
