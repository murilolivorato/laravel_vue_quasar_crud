<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Enums\TicketStatus;
use App\Http\Requests\SaveTicketRequest;
use App\Http\Resources\TicketResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use App\Http\Filter\TicketFilter;

class TicketController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index(TicketFilter $filter, Request $request): JsonResponse
    {
        $tickets = Ticket::with(['category', 'creator'])
            ->orderBy('created_at', 'desc')
            ->filter($filter)
            ->paginate($this->pagination, ['*'], 'page', $request['page']);

        return $this->successResponse(
            TicketResource::collection($tickets)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaveTicketRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['created_by'] = 1; // Default to first user

        $ticket = Ticket::create($validated);

        return $this->successResponse(
            new TicketResource($ticket->load(['category', 'creator'])),
            'Ticket created successfully',
            201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket): JsonResponse
    {
        $ticket->load(['category', 'creator']);
        return $this->successResponse(
            new TicketResource($ticket)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SaveTicketRequest $request, Ticket $ticket): JsonResponse
    {
        $ticket->update($request->validated());
        return $this->successResponse(
            new TicketResource($ticket->load(['category', 'creator'])),
            'Ticket updated successfully'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket): JsonResponse
    {
        $ticket->delete();
        return $this->successResponse(
            null,
            'Ticket deleted successfully'
        );
    }
}
