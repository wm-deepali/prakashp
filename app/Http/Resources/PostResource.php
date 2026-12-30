<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Post;
use App\Helpers\TranslateHelper;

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
            'id' => $this->id,
            'user_id' => $this->user_id,
            'postnumber' => $this->postnumber,
            'state' => $this->state,
            'city_id' => $this->city_id,
            'city' => $this->city,
            'slug' => $this->slug,
            'video' => $this->video,
            'image' => $this->image,
            'title' => $this->title != '' ? TranslateHelper::batchTranslate($this->title) : $this->title,
            'content' => $this->content != '' ? TranslateHelper::batchTranslate($this->content) : $this->content,
            'metatitle' => $this->metatitle != '' ? TranslateHelper::batchTranslate($this->metatitle) : $this->metatitle,
            'metakeyword' => $this->metakeyword != '' ? TranslateHelper::batchTranslate($this->metakeyword) : $this->metakeyword,
            'metadescription' => $this->metadescription != '' ? TranslateHelper::batchTranslate($this->metadescription) : $this->metadescription,
            'imagetag' => $this->imagetag,
            'approvedby_id' => $this->approvedby_id,
            'status' => $this->status,
            'likes' => $this->likes,
            'views' => $this->views,
            'created_at' => $this->created_at,
        ];
    }
}
