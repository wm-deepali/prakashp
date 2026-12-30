<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Aboutus;
use App\Helpers\TranslateHelper;


class AboutusResource extends JsonResource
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
            'content1' => TranslateHelper::batchTranslate($this->content1),
            'content2' => TranslateHelper::batchTranslate($this->content2),
            'address' => TranslateHelper::batchTranslate($this->address),
            'contact1' => $this->contact1,
            'contact2' => $this->contact2,
            'map' => $this->map,
        ];
    }
}
