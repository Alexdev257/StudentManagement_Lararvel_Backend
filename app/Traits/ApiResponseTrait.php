<?php
namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponseTrait
{
    public function successResponse($data, $message = null, $code = 200): JsonResponse
    {
        return response()->json([
            'status'=> 'success',
            'message' => $message,
            'data' => $data
        ], $code);
    }

    public function errorResponse($message, $code): JsonResponse
    {
        return response()->json([
            'status'=>'error',
            'message' => $message,
            'data' => null
        ], $code);
    }
}
