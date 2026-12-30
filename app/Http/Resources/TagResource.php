<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Tag;
use App\Helpers\TranslateHelper;

class TagResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        //return parent::toArray($request);
       
        return [
            'id' => $this->id,
            'name' => TranslateHelper::batchTranslate($this->name),
            'slug' => $this->slug,
            'metatitle' => TranslateHelper::batchTranslate($this->metatitle),
            'metadescription' => TranslateHelper::batchTranslate($this->metadescription),
            'metakeyword' => TranslateHelper::batchTranslate($this->metakeyword),
            'status' => $this->status
        ];
    }
}
