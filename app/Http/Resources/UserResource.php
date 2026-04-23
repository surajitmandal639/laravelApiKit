<?php

namespace App\Domain\Auth\Resources; // ডোমেইন অনুযায়ী নেমস্পেস

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'email'       => $this->email,
            
            // Pluck করলে শুধু নামের একটি সিম্পল অ্যারে আসবে
            'roles'       => $this->whenLoaded('roles', function() {
                return $this->roles->pluck('name');
            }),

            // Permission এর সাথে Pivot ডাটা
            'permissions' => $this->whenLoaded('permissions', function() {
                return $this->permissions->map(fn($p) => [
                    'name' => $p->name,
                    'type' => $p->pivot->type ?? 'n/a' // pivot চেক করা ভালো
                ]);
            }),

            'created_at'  => $this->created_at?->toDateTimeString(),
        ];
    }
}
