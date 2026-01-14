<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DestionationResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,
            'country_code' => $this->country_code,
            'type' => $this->type,
        ];
    }

    /**
     * Customize the response format.
     */
    public function withResponse($request, $response)
    {
        $data = $response->getData(true); // Obtener datos originales
        $response->setData(['destionation' => $data['data']]);
    }
}
