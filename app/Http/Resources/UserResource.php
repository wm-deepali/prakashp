<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\User;
use DB;
use App\Helpers\TranslateHelper;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        $url = env('APP_URL').'storage/app/public/';
        //return parent::toArray($request);
        return [
            'id' => $this->id,
            'name' => TranslateHelper::batchTranslate($this->name) ?? '',
            'username' => $this->username != '' ? TranslateHelper::batchTranslate($this->username) : '',
            'dob' => $this->dob,
            'country_code' => $this->country_code ?? '',
            'email' => $this->email ?? '',
            'contact' => $this->contact ?? '',
            'gender' => $this->gender,
            'address' => $this->address,
            'state_id' => $this->state_id,
            'city_id' => $this->city_id,
            'image' => $this->image != '' ? $url.$this->image : $this->image,
            'cv' => $this->cv,
            'role' => $this->role,
            'status' => $this->status,
            'added_by' => $this->added_by,
            'user_number' => $this->user_number,
            'google_id' => $this->google_id,
            'account_status' => $this->account_status,
            'fcm_token' => $this->fcm_token,
            'state' => $this->whenLoaded('state'),
            'city' => $this->whenLoaded('city'),
            'profile_pic' => $this->image != '' ? $url.$this->image : $this->image,
        ];
    }
}
