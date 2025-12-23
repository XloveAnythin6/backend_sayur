<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Get current user profile.
     */
    public function profile(Request $request)
    {
        return $this->success($request->user(), 'User profile retrieved successfully');
    }

    /**
     * Update user profile.
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'full_name' => 'sometimes|required|string|max:100',
            'username' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('users')->ignore($user->id),
            ],
            // Password update usually requires separate flow or confirmation, but basic update here
            'password' => 'sometimes|string|min:6',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors()->first(), 400, $validator->errors());
        }

        if ($request->has('full_name')) {
            $user->full_name = $request->full_name;
        }

        if ($request->has('username')) {
            $user->username = $request->username;
        }

        if ($request->has('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->save();

        return $this->success($user, 'Profile updated successfully');
    }
}
