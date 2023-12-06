<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Update the user's password.
     *
     * @param \App\Models\User $user
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePassword(User $user, Request $request) {
        // Validate the request
        $request->validate([
            'newPassword' => 'required|min:8', // Add any other validation rules you need
        ]);

        // Update the user's password
        $newPassword = $request->input('newPassword');
        $user->password = Hash::make($newPassword);
        $user->save();

        return response()->json([
            'title' => 'Password Updated Successfully!',
            'message' => 'Your password has been updated.'
        ]);
    }


    /**
     * Check if the provided password matches the user's current hashed password.
     *
     * @param \App\Models\User $user
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkPassword(User $user, Request $request) {
        $currentPassword = $request->input('currentPassword');
    
        if (Hash::check($currentPassword, $user->password)) {
            // Passwords match, you can return a success response
            return response()->json(['success' => true]);
        }
    
        // Passwords do not match
        return response()->json(['success' => false]);
    }
}
