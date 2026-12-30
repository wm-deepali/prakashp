<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\SiteIntro;
use App\Helpers\TranslateHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class SiteIntroResource extends JsonResource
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
            'heading' => TranslateHelper::batchTranslate($this->heading),
            'short_description' => TranslateHelper::batchTranslate($this->short_description),
            'image' => $this->image,
        ];
    }
}
