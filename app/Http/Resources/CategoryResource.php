<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Category;
use App\Helpers\TranslateHelper;
use App\Http\Resources\SubCategoryResource;


class CategoryResource extends JsonResource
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
            'hassubcategory' => $this->hassubcategory,
            'status' => $this->status,
            'subcategories' => SubCategoryResource::collection($this->whenLoaded('subcategories')),
        ];
    }
}
