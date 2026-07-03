<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    //
    public function showChangePasswordForm()
    {
        return view('backend.change-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'          => 'required|string',
            'new_password'              => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/'
            ],
            'new_password_confirmation' => 'required|string',
        ], [
            'new_password.regex' => 'The new password must be at least 8 characters long, contain letters and numbers, and include at least one special character (@, $, !, %, *, #, ?, &).',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            Log::warning("Failed password change attempt for admin user {$user->id} ({$user->email}) from IP {$request->ip()}.");

            return back()->withErrors(['current_password' => 'Current password does not match our records.']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        Log::info("Admin user {$user->id} ({$user->email}) changed their password successfully from IP {$request->ip()}.");

        // Log out the user after password change for security
        Auth::logout();

        return back()->with('success', 'Password changed successfully.');
    }
}
