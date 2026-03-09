<?php

namespace App\Http\Controllers\Api\V1;

use App\Contracts\UserServiceInterface;
use App\DTO\UserDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\RegisterRequest;

/**
 * @OA\Info(
 *     title="API Documentation",
 *     version="1.0.0",
 *     description="API documentation for the application"
 * )
 *
 * @OA\Server(
 *     url="http://localhost:8080/api",
 *     description="Local server"
 * )
 */
class AuthController extends Controller
{
    public function __construct(protected UserServiceInterface $userService) {}

    /**
     * @OA\Post(
     *     path="/v1/register",
     *     summary="Register a new user",
     *     tags={"Authentication"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"nickname", "avatar"},
     *
     *             @OA\Property(property="nickname", type="string", example="john_doe", description="Unique nickname (letters, numbers, underscore)"),
     *             @OA\Property(property="avatar", type="string", example="data:image/png;base64,iVBORw0...", description="Base64 encoded image (max 2MB, formats: jpeg, png, gif, bmp)")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="User registered successfully",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="User registered successfully"),
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Validation failed"),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 @OA\Property(property="nickname", type="array", @OA\Items(type="string", example="The nickname has already been taken."))
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=429,
     *         description="Too many requests",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Too Many Attempts.")
     *         )
     *     )
     * )
     */
    public function register(RegisterRequest $request)
    {
        $userDTO = UserDTO::fromRequest($request);
        $registeredUser = $this->userService->register($userDTO);

        return response()->json(['message' => 'User registered successfully'], 201);
    }
}
