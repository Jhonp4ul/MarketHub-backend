<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserProfileResource;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserProfileController extends Controller
{
    // GET all users
    public function index()
    {
        return UserProfileResource::collection(
            UserProfile::latest()->get()
        );
    }

    // POST create user
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:user_profiles,email',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'role' => 'nullable|in:customer,admin',
            'status' => 'nullable|boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = UserProfile::create($validated);

        return new UserProfileResource($user);
    }

    // GET one user
    public function show(UserProfile $userProfile)
    {
        return new UserProfileResource($userProfile);
    }

    // PUT update user
    public function update(Request $request, UserProfile $userProfile)
    {
        $validated = $request->validate([
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:user_profiles,email,' . $userProfile->id,
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'role' => 'nullable|in:customer,admin',
            'status' => 'nullable|boolean',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $userProfile->update($validated);

        return new UserProfileResource($userProfile);
    }

    // DELETE user
    public function destroy(UserProfile $userProfile)
    {
        $userProfile->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }
}