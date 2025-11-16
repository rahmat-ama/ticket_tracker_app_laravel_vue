<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterStoreRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        try {
            if (!Auth::guard('web')->attempt($request->only('email', 'password'))) {
                return \response()->json([
                    'message' => 'Unauthorized',
                    'data' => \null
                ], 401);
            }

            $user = Auth::user();
            $token = $user->createToken('auth_token')
                            ->plainTextToken;
            $user['token'] = $token;

            return response()->json([
                'message' => 'Login Berhasil',
                'data' => [
                    'token' => $token,
                    'user' => new UserResource($user)
                ]
            ], 200);

        } catch (\Exception $e) {
            return \response()->json([
                'message' => 'Terjadi Kesalahan',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function profile()
    {
        try {
            $user = Auth::user();

            return response()->json([
                'message' => 'Profile Berhasil Dimuat',
                'data' => new UserResource($user),
            ], 200);
        } catch (\Exception $e) {
            return \response()->json([
                'message' => 'Terjadi Kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logout()
    {
        try {
            $user = Auth::user();
            $user->currentAccessToken()->delete();

            return \response()->json([
                'message' => 'Logout Berhasil',
                'data' => \null
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi Kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function register(RegisterStoreRequest $request)
    {
        $data = $request->validated();
        
        DB::beginTransaction(); // Agar ketika terjadi kesalahan tidak langsung diinput ke DB

        try {
            $user = new User([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']) ,
            ]);
            $user->save();
            
            $token  = $user->createToken('auth_token')->plainTextToken;
            
            DB::commit();

            return response()->json([
                'message' => 'Registrasi Berhasil',
                'data' => [
                    'token' => $token,
                    'user' => new UserResource($user)
                ]
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Terjadi Kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
