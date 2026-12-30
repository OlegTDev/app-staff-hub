<?php

namespace App\Http\Resources;

use App\Models\Dictionary\Sanatorium;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin Sanatorium
 */
class SanatoriumResource extends JsonResource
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
            'city' => $this->city,
            'address' => $this->address,
            'infrastructure' => $this->infrastructure,
            'services' => $this->services,
            'medical_profiles' => $this->medical_profiles,
            'description' => $this->description,
            'photo_thumbnail' => $this->photo_thumbnail ? Storage::url($this->photo_thumbnail) : null,
            'sort_order' => $this->sort_order,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'photos' => $this->whenLoaded('photos', fn () => SanatoriumPhotoResource::collection($this->photos)),
        ];
    }
}
