<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_profile_id' => $this->user_profile_id,
            'product_id' => $this->product_id,
            'quantity' => $this->quantity,

            'product' => new ProductResource(
                $this->whenLoaded('product')
            ),

            'user' => new UserProfileResource(
                $this->whenLoaded('user')
            ),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}