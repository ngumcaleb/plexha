<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateProfileRequest;
use App\Http\Resources\Api\UserResource;
use App\Services\StudentProfileService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(private readonly StudentProfileService $profiles) {}

    public function show(Request $request): UserResource
    {
        return new UserResource($request->user()->load('studentProfile'));
    }

    public function update(UpdateProfileRequest $request): UserResource
    {
        return new UserResource($this->profiles->update($request->user(), $request->validated()));
    }
}
