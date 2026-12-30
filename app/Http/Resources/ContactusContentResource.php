<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Helpers\TranslateHelper;

class ContactusContentResource extends JsonResource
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
            'text' => TranslateHelper::batchTranslate($this->text),
            'banner' => $this->banner,
        ];
    }
}
