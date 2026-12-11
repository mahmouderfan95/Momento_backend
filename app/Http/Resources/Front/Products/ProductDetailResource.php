<?php

namespace App\Http\Resources\Front\Products;

use App\Http\Resources\Admin\Categories\CategoryResource;
use App\Http\Resources\Admin\Products\ProductAttributeOptionResource;
use App\Http\Resources\Admin\Products\ProductMediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailResource extends JsonResource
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
            'name' => [
                'ar' => $this->getTranslation('name','ar'),
                'en' => $this->getTranslation('name','en'),
            ],
            'description' => [
                'ar' => $this->getTranslation('description','ar'),
                'en' => $this->getTranslation('description','en'),
            ],
            'status' => $this->status,
            'image' => $this->imageUrl,
            'price' => $this->price,
            'price_after_discount' => $this->price_after_discount,
            'discount_ends_at' => $this->discount_ends_at,
            'available_quantity' => $this->available_quantity,
            'category' => CategoryResource::make($this->whenLoaded('category')),
            'rating' => [
                'average' => round((float) ($this->ratings_avg_rating ?? 0), 1),
                'count'   => (int) ($this->ratings_count ?? 0),
            ],
            'attributes' => $this->whenLoaded('attributeOptions', fn () =>
            ProductAttributeResource::collection(
                $this->attributeOptions
                    ->groupBy('attribute_id')
                    ->map(fn ($options) => [
                        'attribute' => $options->first()->attribute,
                        'options'   => $options,
                    ])
                    ->values()
            )
            ),
            'media' => ProductMediaResource::collection($this->whenLoaded('media')),
        ];
    }
}
