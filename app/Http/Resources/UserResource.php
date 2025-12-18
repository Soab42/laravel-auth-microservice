<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $request->user()->id, // or $this->id
            'display_name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'role' => $this->role,
            // Custom logic:
            'status' => $this->is_active ? 'Active' : 'Inactive',
            'joined_date' => $this->created_at->format('Y-m-d'),
        ];
    }
}
