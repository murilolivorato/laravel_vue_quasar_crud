<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Requests\SaveUserRequest;
use App\Http\Requests\DeleteUserRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Http\Filter\UserFilter;

class UserController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index(UserFilter $filter, Request $request): JsonResponse
    {
        $users = User::with(['tickets', 'ticketCategories'])
            ->orderBy('name')
            ->filter($filter)
            ->paginate($this->pagination, ['*'], 'page', $request['page']);

        return $this->successResponse(
            UserResource::collection($users)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaveUserRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $validated['password'] = Hash::make($validated['password']);
        $validated['email_verified_at'] = now();

        $user = User::create($validated);

        return $this->successResponse(
            new UserResource($user),
            'User created successfully',
            201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): JsonResponse
    {
        $user->load(['tickets', 'ticketCategories']);
        return $this->successResponse(
            new UserResource($user)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SaveUserRequest $request, User $user): JsonResponse
    {
        $user->update($request->validated());

        return $this->successResponse(
            new UserResource($user),
            'User updated successfully'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeleteUserRequest $request, User $user): JsonResponse
    {
        $user->delete();

        return $this->successResponse(
            null,
            'User deleted successfully'
        );
    }
}
