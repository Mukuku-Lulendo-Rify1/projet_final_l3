<?php
namespace App\Traits;

trait ApiResponseTrait
{
    public function success($data, $message = "OK", $code = 200)
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    public function error($message = "Erreur", $code = 400)
    {
        return response()->json([
            'status' => false,
            'message' => $message
        ], $code);
    }
}