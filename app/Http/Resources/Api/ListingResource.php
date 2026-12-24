<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Enums\ApplicationMethod;

class ListingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $offer = $this->relationLoaded('offerDetails') ? $this->offerDetails : null;
        $opportunity = $this->relationLoaded('opportunityDetails') ? $this->opportunityDetails : null;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'type' => $this->type->value,
            'type_label' => $this->type->label(),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'business' => new BusinessResource($this->whenLoaded('business')),
            'description' => $this->description,
            'media_urls' => collect($this->media)->map(fn ($path) => asset('storage/'.$path))->values()->all(),
            'start_date' => $this->start_date?->toDateString(),
            'end_date' => $this->end_date?->toDateString(),
            'deadline' => $this->deadline?->toDateString(),
            'event_date' => $this->event_date?->toIso8601String(),
            'location' => $this->location,
            'is_remote' => $this->is_remote,
            'terms' => $this->terms,
            'external_url' => $this->external_url,
            'offer' => $offer ? [
                'discount_type' => $offer->discount_type->value,
                'discount_value' => $offer->discount_value,
                'benefit' => $offer->benefitLabel(),
                'redemption_method' => $offer->redemption_method->value,
                'redemption_method_label' => $offer->redemption_method->label(),
                'redemption_instructions' => $offer->redemption_instructions,
            ] : null,
            'opportunity' => $opportunity ? [
                'opportunity_type' => $opportunity->opportunity_type->value,
                'opportunity_type_label' => $opportunity->opportunity_type->label(),
                'eligibility' => $opportunity->eligibility,
                'application_method' => $opportunity->application_method->value,
                'application_method_label' => $opportunity->application_method->label(),
                'accepts_applications_in_plexha' => $opportunity->application_method === ApplicationMethod::Plexha,
                'application_url' => $opportunity->application_url,
                'application_contact' => $opportunity->application_contact,
                'organisation_name' => $opportunity->organisation_name,
            ] : null,
            'is_featured' => (bool) $this->featured_at,
            'public_url' => $this->publicPath(),
            'is_saved' => $this->when(isset($this->is_saved), (bool) $this->is_saved),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
