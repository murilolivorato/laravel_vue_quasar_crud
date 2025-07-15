<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Include relationships when loaded
            'tickets_count' => $this->whenCounted('tickets'),
            
            // Include full relationships when loaded
            'creator' => new UserResource($this->whenLoaded('creator')),
            'tickets' => TicketResource::collection($this->whenLoaded('tickets')),
        ];
    }
} 