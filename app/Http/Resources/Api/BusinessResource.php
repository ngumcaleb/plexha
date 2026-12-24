<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BusinessResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'description' => $this->description,
            'phone' => $this->phone,
            'email' => $this->email,
            'website' => $this->website,
            'social_links' => $this->social_links,
            'address' => $this->address,
            'location_text' => $this->location_text,
            'logo_url' => $this->logo_path ? asset('storage/'.$this->logo_path) : null,
            'cover_url' => $this->cover_path ? asset('storage/'.$this->cover_path) : null,
            'public_url' => route('public.businesses.show', ['business' => $this->slug]),
        ];
    }
}
