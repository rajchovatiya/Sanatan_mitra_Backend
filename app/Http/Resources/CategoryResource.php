<?php

namespace App\Http\Resources;

use App\Models\Category;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Category */
class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'parent_id' => $this->parent_id,
            'name' => $this->tr('name'),
            'description' => $this->tr('description'),
            'icon_url' => Media::url($this->icon_path),
            'children' => $this->whenLoaded('children', fn () =>
                self::collection($this->children)->resolve($request)
            ),
        ];
    }
}
