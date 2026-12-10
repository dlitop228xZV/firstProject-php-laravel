<?php

namespace App\Http\Controllers;

use App\Http\Requests\Group\StoreRequest;
use App\Services\GroupService;
use Illuminate\Http\JsonResponse;

class GroupController extends Controller
{
    public function __construct(
        private GroupService $groupService
    ) {}

    public function store(StoreRequest $request): JsonResponse
    {
        $group = $this->groupService->createGroup($request->validated());

        return response()->json([
            'data' => $group,
        ], 201, [], JSON_UNESCAPED_UNICODE);
    }

}
