<?php
namespace App\Http\Controllers;

use App\Services\AuthService;
use App\Http\Requests\LoginRequest;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private AuthService $authService) {}

    #[OA\Post(path: "/api/login", summary: "Login using SPA Cookie Auth", tags: ["Authentication"])]
    #[OA\RequestBody(
        required: true, 
        content: new OA\JsonContent(properties: [
            new OA\Property(property: "email", type: "string", format: "email", example: "admin@example.com"), 
            new OA\Property(property: "password", type: "string", example: "password")
        ])
    )]
    #[OA\Response(response: 200, description: "Successfully logged in")]
    public function login(LoginRequest $request) {
        $user = $this->authService->login($request->validated());
        return $this->successResponse($user, "Logged in successfully (Session Cookie set)");
    }

    #[OA\Post(path: "/api/logout", summary: "Logout", tags: ["Authentication"], security: [["sanctum" => []]])]
    #[OA\Response(response: 200, description: "Successfully logged out")]
    public function logout() {
        $this->authService->logout();
        return $this->successResponse(null, "Logged out successfully");
    }

    #[OA\Get(path: "/api/user", summary: "Get currently authenticated user", tags: ["Authentication"], security: [["sanctum" => []]])]
    #[OA\Response(response: 200, description: "Success")]
    public function user(Request $request) {
        return $this->successResponse($request->user());
    }
}
