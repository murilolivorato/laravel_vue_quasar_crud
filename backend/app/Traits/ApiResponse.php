<?php
namespace App\Traits;

use Illuminate\Http\Response;

trait ApiResponse
{
    public function successResponse($data = null, $message = null, $code = Response::HTTP_OK)
    {
        $response = [
            'success' => true,
            'data' => $data
        ];
        
        if ($message) {
            $response['message'] = $message;
        }
        
        return response()->json($response, $code);
    }
    
    public function validResponse($data, $code = Response::HTTP_OK)
    {
        return response()->json(['data' => $data], $code);
    }

    public function errorResponse($errors, $statusCode = Response::HTTP_BAD_REQUEST)
    {
        if (is_string($errors)) {
            return response()->json([
                'message' => $errors,
                'status' => $statusCode
            ], $statusCode);
        }

        return response()->json([
            'errors' => $errors
        ]);
    }

    protected function notAuthorized($message) {
        return $this->error([
            'status' => 401,
            'message' => $message,
            'source' => ''
        ]);
    }

    public function errorMessage($message, $code)
    {
        return response($message, $code)->header('Content-Type', 'application/json');
    }
}
