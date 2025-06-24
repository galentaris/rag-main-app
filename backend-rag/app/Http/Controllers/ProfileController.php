<?php

namespace App\Http\Controllers;

use App\Services\ProfileService;
use Symfony\Component\HttpFoundation\Response;

class ProfileController extends Controller
{
    public function __construct(private ProfileService $profileService) {}
    
    /**
     * Get the authenticated user's profile
     * 
     * @return Response
     */
    public function show(): Response
    {
        $profile = $this->profileService->getCurrentUserProfile();
        
        return response()->json([
            'message' => 'Profile fetched successfully',
            'user' => $profile
        ], 200);
    }
}