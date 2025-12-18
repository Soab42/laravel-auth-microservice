<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Events\Registered;
use App\Services\AuthService;
class AuthController extends Controller
{
    protected $authService;

    // Inject the service
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }
    public function register(RegisterRequest $request)
    {
        try {
            // Logic is delegated to the service
            $user = $this->authService->registerUser($request->validated());

            return response()->json([
                'status' => true,
                'message' => 'User registered successfully',
                'data' => $user
            ], 201);

        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function login(LoginRequest $request)
    {
        try{
            // 1. Get the input
            $input = $request->identifier;

            // 2. Search in Email OR Username OR Phone
            $user = User::where('email', $input)
                ->orWhere('username', $input)
                ->orWhere('phone', $input)
                ->first();

            // 3. Check credentials (User exists AND Password matches)
            if (! $user || ! Hash::check($request->password, $user->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid credentials',
                ], 401);
            }

            // NEW CHECK: Is email verified?
            if (! $user->hasVerifiedEmail()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Email is not verified. Please check your inbox.',
                ], 403);
            }


            // 4. Check if active
            if (! $user->is_active) {
                return response()->json([
                    'status' => false,
                    'message' => 'Account is deactivated',
                ], 403);
            }

            // 1. Create Access Token (Short Lived, for API access)
            $accessToken = $user->createToken('access_token', ['access-api'], now()->addMinutes(20));

            // 2. Create Refresh Token (Long Lived, ONLY for refreshing)
            $refreshToken = $user->createToken('refresh_token', ['issue-access-token'], now()->addDays(7));

            return response()->json([
                'status' => true,
                'message' => 'User logged in successfully',
                'data' => [
                    'user' => $user,
                    'access_token' => $accessToken->plainTextToken,
                    'refresh_token' => $refreshToken->plainTextToken, // Send this too!
                    'token_type' => 'Bearer',
                ],
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        // 1. Get the user from the request
        // 2. Get the SPECIFIC token they used to make this request
        // 3. Delete it
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully',
        ], 200);
    }

    public function refreshToken(Request $request)
    {
        // 1. Check if the token used is actually a "Refresh Token"
        // We check the ability name we assigned in Step 2
        if (! $request->user()->tokenCan('issue-access-token')) {
            return response()->json([
                'message' => 'Invalid Token. Please use a Refresh Token.'
            ], 403);
        }

        // 2. Create a NEW Access Token
        $newAccessToken = $request->user()->createToken('access_token', ['access-api'], now()->addMinutes(20));

        return response()->json([
            'status' => true,
            'message' => 'Token refreshed',
            'access_token' => $newAccessToken->plainTextToken,
        ], 200);
    }
}
