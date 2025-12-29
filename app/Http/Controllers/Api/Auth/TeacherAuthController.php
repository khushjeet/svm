<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class TeacherAuthController extends Controller
{
    /**
     * POST /api/v1/auth/teacher/login
     * - Validates email + password
     * - Ensures user role is teacher (accepts teachers/teacher/instructor)
     * - DOES NOT check email verification
     */
    public function login(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $email = $request->input('email');
        $password = $request->input('password');

        // Find user by email
        $user = User::where('email', $email)->first();

        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Role check: accept plural & singular forms + common synonyms
        $acceptedRoles = ['teacher', 'teachers', 'instructor', 'instructors'];
        $isTeacher = false;

        if (method_exists($user, 'hasRole')) {
            foreach ($acceptedRoles as $r) {
                if ($user->hasRole($r)) {
                    $isTeacher = true;
                    break;
                }
            }
        } elseif (isset($user->role)) {
            $isTeacher = in_array(strtolower($user->role), $acceptedRoles, true);
        }

        if (! $isTeacher) {
            return response()->json([
                'status' => false,
                'message' => 'Account is not a teacher'
            ], 403);
        }

        // Check password
        if (! Hash::check($password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // ISSUE TOKEN (no email verification check)
        $tokenResult = $user->createToken('teacher-login-token');
        $plainTextToken = $tokenResult->plainTextToken;

        // Minimal safe user payload
        $userPayload = [
            'id'         => $user->id,
            'name'       => $user->name,
            'email'      => $user->email,
            'role'       => $user->role ?? null,
            'teacher_id' => $user->teacher_id ?? null,
            'avatar'     => $user->avatar ?? null,
        ];

        return response()->json([
            'status'  => true,
            'message' => 'Login successful',
            'data'    => [
                'token'      => $plainTextToken,
                'token_type' => 'Bearer',
                'expires_in' => null,
                'user'       => $userPayload,
            ],
        ], 200);
    }

    /**
     * GET /api/v1/teacher/me
     */
    public function me(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role ?? null,
                    'teacher_id' => $user->teacher_id ?? null,
                    'avatar' => $user->avatar ?? null,
                ],
            ],
        ]);
    }

    /**
     * POST /api/v1/auth/teacher/logout
     */
    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user && $request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Logged out'
        ]);
    }
}
