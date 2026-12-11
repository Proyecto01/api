<?php

namespace App\Http\Resources\V2;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PostCollection extends ResourceCollection
{

    public $collects = PostResources::class; //para que devuelva la informacion personalizada en PostResources, y no la de BD.

    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'data' => $this->collection, //devuelve informacion con formato de BD, no la personalizada en PostResources.
            'meta' => [
                'organization' => 'My Organization',
                'authors' => [
                    'gparatcha',
                    'gparatcha@gmail.com'
                ]
            ],
            'type' => 'articles'
        ];
    }
}
