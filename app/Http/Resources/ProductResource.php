<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'slug' => $this->slug,
            'price' => $this->price,
            'description' => $this->description,
            'category' => $this->category ? [
                'uuid' => $this->category->uuid,
                'name' => $this->category->name,
            ] : null,
            'tags' => $this->tags->map(function ($tag) {
                return [
                    'uuid' => $tag->uuid,
                    'name' => $tag->name,
                ];
            })->values(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}