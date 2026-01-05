<?php

namespace App\Http\Responses;

trait ApiResponse
{
  protected function success(mixed $data = null, string $message = 'OK', int $status = 200, array $meta = [])
  {
      return response()->json([
          'status'  => 'success',
          'message' => $message,
          'data'    => $data,
          'meta'    => $meta,
      ], $status);
  }

  protected function error(string $message, int $status = 400, array $errors = [], array $meta = [])
  {
      return response()->json([
          'status'  => 'error',
          'message' => $message,
          'errors'  => $errors,
          'meta'    => $meta,
      ], $status);
  }
}