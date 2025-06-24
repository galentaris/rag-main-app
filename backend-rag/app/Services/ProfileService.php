<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProfileService
{
    /**
     * Get the authenticated user's profile
     * 
     * @return User
     */
    public function getCurrentUserProfile(): User
    {
        return User::with('role')->find(Auth::id());
    }
}