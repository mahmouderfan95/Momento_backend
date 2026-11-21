<?php
namespace App\Services\Front;
use App\Enums\StatusEnum;
use App\Models\Product;
use App\Repositories\Eloquent\Front\ProductRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    public function __construct(protected ProductRepository $productRepository){}
    public function details($id) : array
    {
        $product = $this->productRepository->findActiveOrFail($id, [
            'category:id,name',
            'media',
            'attributeOptions.attribute',
        ]);
        return [
            'product' => $product,
            'related' => $this->productRepository->getRelated($product),
        ];
    }
    public function getCategoryProducts($categoryId) : LengthAwarePaginator
    {
        return Product::query()->where('category_id', $categoryId)
            ->where('status',StatusEnum::ACTIVE->value)
            ->paginate(20);
    }
    public function searchProducts($request) : LengthAwarePaginator
    {
        $lang = $request->header('lang','en');
        $query = Product::query();
        $query->when('name', function ($q) use ($request,$lang) {
            $q->where("name->$lang",'like',"%{$request->search}%");
        });
        $query->when($request->min_price, fn($q) =>
            $q->where('price', '>=', $request->min_price)
        );

        $query->when($request->max_price, fn($q) =>
        $q->where('price', '<=', $request->max_price)
        );

        $query->when($request->category_ids, function ($q) use ($request) {
            $categoryIds = array_filter((array) $request->category_ids);
            if (!empty($categoryIds)) {
                $q->whereIn('category_id', $categoryIds);
            }
        });

        $products = $query->with(['category','media','attributeOptions.attribute','ratings'])
            ->paginate(20);
        return $products;
    }
}
