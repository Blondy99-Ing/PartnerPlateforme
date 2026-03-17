<?php

namespace App\Http\Resources\Api\V1\Auth;

use Illuminate\Http\Resources\Json\JsonResource;

class AuthUserResource extends JsonResource
{
    public function toArray($request): array
    {
        $this->loadMissing('role');

        return [
            'id' => $this->id,
            'user_unique_id' => $this->user_unique_id,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'phone' => $this->phone,
            'email' => $this->email,
            'partner_id' => $this->partner_id,
            'role' => $this->role ? [
                'id' => $this->role->id,
                'name' => $this->role->name,
                'slug' => $this->role->slug,
                'description' => $this->role->description,
            ] : null,
        ];
    }
}