<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Regions\StoreRequest;
use App\Http\Requests\Admin\Regions\UpdateRequest;
use App\Http\Resources\Admin\Regions\RegionCollection;
use App\Http\Resources\Admin\Regions\RegionResource;
use App\Services\Admin\RegionService;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class RegionController extends Controller implements HasMiddleware
{
    use ApiResponseAble;
    public static function middleware(): array
    {
        return [
            new Middleware('permission:show-areas',   only: ['index', 'show']),
            new Middleware('permission:add-areas', only: ['store']),
            new Middleware('permission:update-areas', only: ['update']),
            new Middleware('permission:delete-areas', only: ['destroy']),
        ];
    }
    public function __construct(protected RegionService $service){}
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'search']);
        $perPage = (int) $request->get('per_page', 15);

        $coupons = $this->service->list($filters, $perPage);

        return $this->ApiSuccessResponse(RegionCollection::make($coupons));
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $category = $this->service->store($request->validated());

        return $this->ApiSuccessResponse(new RegionResource($category));
    }
    public function show(int $id): JsonResponse
    {
        $category = $this->service->find($id);

        return $this->ApiSuccessResponse(new RegionResource($category));
    }

    public function update(UpdateRequest $request, int $id): JsonResponse
    {
        $category = $this->service->update($id, $request->validated());

        return $this->ApiSuccessResponse(new RegionResource($category));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return $this->ApiSuccessResponse([],__('messages.deleted_successfully'));
    }
}
