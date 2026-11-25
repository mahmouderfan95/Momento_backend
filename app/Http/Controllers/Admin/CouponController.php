<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Coupons\StoreRequest;
use App\Http\Requests\Admin\Coupons\UpdateRequest;
use App\Http\Resources\Admin\Coupons\CouponCollection;
use App\Http\Resources\Admin\Coupons\CouponResource;
use App\Services\Admin\CouponService;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CouponController extends Controller implements HasMiddleware
{
    use ApiResponseAble;
    public static function middleware(): array
    {
        return [
            new Middleware('permission:show-coupons',   only: ['index', 'show']),
            new Middleware('permission:add-coupons', only: ['store']),
            new Middleware('permission:edit-coupons', only: ['update']),
            new Middleware('permission:delete-coupons', only: ['destroy']),
        ];
    }
    public function __construct(protected CouponService $service){}
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'search']);
        $perPage = (int) $request->get('per_page', 15);

        $coupons = $this->service->list($filters, $perPage);

        return $this->ApiSuccessResponse(CouponCollection::make($coupons));
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $category = $this->service->store($request->validated());

        return $this->ApiSuccessResponse(new CouponResource($category));
    }
    public function show(int $id): JsonResponse
    {
        $category = $this->service->find($id);

        return $this->ApiSuccessResponse(new CouponResource($category));
    }

    public function update(UpdateRequest $request, int $id): JsonResponse
    {
        $category = $this->service->update($id, $request->validated());

        return $this->ApiSuccessResponse(new CouponResource($category));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return $this->ApiSuccessResponse([],__('messages.deleted_successfully'));
    }
}
