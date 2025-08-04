<?php

namespace App\Traits;

trait ApiResponse
{
  /**
   * Return a success response
   *
   * @param mixed $data
   * @param string $message
   * @param int $code
   * @return \Illuminate\Http\JsonResponse
   */
  protected function successResponse($data, $message = "Success", $code = 200)
  {
    return response()->json([
      'status' => 'success',
      'message' => $message,
      'data' => $data
    ], $code);
  }

  /**
   * Return an error response
   *
   * @param string $message
   * @param int $code
   * @param mixed $data
   * @return \Illuminate\Http\JsonResponse
   */
  protected function errorResponse($message = "Error", $code = 500, $data = null)
  {
    return response()->json([
      'status' => 'error',
      'message' => $message,
      'data' => $data
    ], $code);
  }
}
