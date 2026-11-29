<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResources extends JsonResource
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
            'title' => $this->title,
            'content' => $this->content,
            'views' => $this->views,
            'likes' => $this->likes,
            'dislikes' => $this->dislike,
            'created_at' => (string) $this->created_at,
            'updated_at' => (string) $this->updated_at,

        ];
        return parent::toArray($request);
    }
}
