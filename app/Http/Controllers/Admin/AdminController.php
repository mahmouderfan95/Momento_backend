<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Admins\StoreRequest;
use App\Http\Requests\Admin\Admins\UpdateRequest;
use App\Http\Resources\Admin\Admins\AdminCollection;
use App\Http\Resources\Admin\Admins\AdminResource;
use App\Services\Admin\AdminService;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;
class AdminController extends Controller implements HasMiddleware
{
    use ApiResponseAble;
    public static function middleware(): array
    {
        return [
            new Middleware('permission:show-admins',   only: ['index', 'show']),
            new Middleware('permission:add-admins', only: ['store']),
            new Middleware('permission:edit-admins', only: ['update']),
            new Middleware('permission:delete-admins', only: ['destroy']),
        ];
    }
    public function __construct(protected AdminService $service){}
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'search']);
        $perPage = (int) $request->get('per_page', 15);

        $categories = $this->service->list($filters, $perPage);

        return $this->ApiSuccessResponse(AdminCollection::make($categories));
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $category = $this->service->store($request->validated());

        return $this->ApiSuccessResponse(new AdminResource($category));
    }
    public function show(int $id): JsonResponse
    {
        $category = $this->service->find($id);

        return $this->ApiSuccessResponse(new AdminResource($category));
    }

    public function update(UpdateRequest $request, int $id): JsonResponse
    {
        $category = $this->service->update($id, $request->validated());

        return $this->ApiSuccessResponse(new AdminResource($category));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return $this->ApiSuccessResponse([],__('messages.deleted_successfully'));
    }

}
