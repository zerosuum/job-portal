<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;


/**
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer"
 * )
 */
class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'email'    => ['required','email','unique:users,email'],
            'password' => ['required','string','min:6','confirmed'],
            'role'     => ['required','string','in:jobseeker,admin,recruiter'],
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi API berhasil',
            'user'    => $user,
            'token'   => $token,
        ], 201);
    }

        /**
     * @OA\Post(
     *   path="/api/login",
     *   summary="Login user dan mendapatkan token Sanctum",
     *   tags={"Auth"},
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"email","password"},
     *       @OA\Property(
     *         property="email",
     *         type="string",
     *         format="email",
     *         example="della@della.com"
     *       ),
     *       @OA\Property(
     *         property="password",
     *         type="string",
     *         example="password123"
     *       )
     *     )
     *   ),
     *   @OA\Response(
     *     response=200,
     *     description="Login API berhasil",
     *     @OA\JsonContent(
     *       @OA\Property(property="message", type="string", example="Login API berhasil"),
     *       @OA\Property(
     *         property="user",
     *         type="object",
     *         @OA\Property(property="id", type="integer", example=4),
     *         @OA\Property(property="name", type="string", example="della"),
     *         @OA\Property(property="email", type="string", example="della@della.com"),
     *         @OA\Property(property="role", type="string", example="jobseeker")
     *       ),
     *       @OA\Property(
     *         property="token",
     *         type="string",
     *         example="1|LAALCZNGTWSrb1Q5NwdRzddxDUgVmC0KmFWNPkjm61e04828"
     *       )
     *     )
     *   ),
     *   @OA\Response(response=422, description="Validasi gagal")
     * )
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Kredensial tidak valid.'],
            ]);
        }

        $user->tokens()->delete();

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Login API berhasil',
            'user'    => $user,
            'token'   => $token,
        ]);
    }
    public function logout(Request $request)
    {
        $user = $request->user();

        $user->tokens()->delete();

        return response()->json([
            'message' => 'Logout berhasil',
        ]);
    }
}