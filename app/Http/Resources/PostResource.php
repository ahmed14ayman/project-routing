<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' =>$this->id,
            'title' =>$this->title,
            'content' =>$this->content,
            'views' =>$this->views,
            'likes'=> $this->likes,
            'dislikes' => $this->dislikes,
            'created_at' => (string) $this->created_at,
            'updated_at' => (string) $this->updated_at,
            'user' => $this->user,
            'comments_count' => $this->comments->count(),
        ];
        return parent::toArray($request);
    }
}
