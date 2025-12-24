<?php

namespace App\Http\Controllers;

abstract class Controller
{
    // Helper Response Sukses
    protected function successResponse($message, $data = [], $code = 200)
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    // Helper Response Error
    protected function errorResponse($message, $code = 422)
    {
        return response()->json([
            'status' => false,
            'message' => $message
        ], $code);
    }
}