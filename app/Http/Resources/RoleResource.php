<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
   public function toArray($request)
{
    return [
        'id' => $this->id,
        'role_name' => $this->role_name,
        'role_slug' => $this->role_slug,
        'description' => $this->description,
        'status' => $this->status,
    ];
}
}
