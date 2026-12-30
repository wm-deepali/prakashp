<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Subcategory;
use App\Helpers\TranslateHelper;

class SubCategoryResource extends JsonResource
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
            'category_id' => $this->category_id,
            'name' => TranslateHelper::batchTranslate($this->name),
            'slug' => $this->slug,
            'metatitle' => TranslateHelper::batchTranslate($this->metatitle),
            'metadescription' => TranslateHelper::batchTranslate($this->metadescription),
            'metakeyword' => TranslateHelper::batchTranslate($this->metakeyword),
            'status' => $this->status
        ];
    }
}
