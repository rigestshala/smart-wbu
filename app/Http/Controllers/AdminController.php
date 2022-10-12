<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function impersonate(Request $request)
    {

        $request->validate([]);

        // save

        $request->validate([]);

        $email = $request->input('email');
        $user = User::firstWhere('email', $email);

        if ($user === null) abort(404);

        \Auth::login($user);
        return redirect()->route('login')->with('status', ['type' => 'success', 'message' => 'You impersonated successfully!']);
    }
}
