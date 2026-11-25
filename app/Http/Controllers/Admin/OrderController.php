<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Orders\UpdateStatusRequest;
use App\Http\Resources\Admin\Orders\OrderCollection;
use App\Http\Resources\Admin\Orders\OrderResource;
use App\Services\Admin\OrderService;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class OrderController extends Controller implements HasMiddleware
{
    use ApiResponseAble;
    public static function middleware(): array
    {
        return [
            new Middleware('permission:show-orders',   only: ['index', 'show']),
//            new Middleware('permission:add-coupons', only: ['store']),
            new Middleware('permission:update-order-status', only: ['update-status']),
//            new Middleware('permission:delete-coupons', only: ['destroy']),
        ];
    }
    public function __construct(protected OrderService $service){}
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'search']);
        $perPage = (int) $request->get('per_page', 15);

        $categories = $this->service->list($filters, $perPage);

        return $this->ApiSuccessResponse(OrderCollection::make($categories));
    }

//    public function store(StoreRequest $request): JsonResponse
//    {
//        $category = $this->service->store($request->validated());
//
//        return $this->ApiSuccessResponse(new CategoryResource($category));
//    }
    public function show(int $id): JsonResponse
    {
        $order = $this->service->find($id);

        return $this->ApiSuccessResponse(new OrderResource($order));
    }

//    public function update(UpdateRequest $request, int $id): JsonResponse
//    {
//        $category = $this->service->update($id, $request->validated());
//
//        return $this->ApiSuccessResponse(new CategoryResource($category));
//    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return $this->ApiSuccessResponse([],__('messages.deleted_successfully'));
    }
    public function updateStatus(int $id, UpdateStatusRequest $request): JsonResponse
    {
        $this->service->updateOrderStatus(
            $id,
            OrderStatusEnum::from($request->validated('status')),
            $request->validated('cancel_reason')
        );

        return $this->ApiSuccessResponse([], 'order status updated successfully');
    }
}
