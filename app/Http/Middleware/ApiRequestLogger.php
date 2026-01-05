<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ApiRequestLogger
{

  public function handle(Request $request, Closure $next)
  {
    $response = $next($request);

    if ($request->is('api/*')) {
      Log::channel('stack')->info('API Request', [
        'path'   => $request->path(),
        'method' => $request->method(),
        'userId' => optional($request->user())->id,
        'status' => $response->getStatusCode(),
      ]);
    }

    return $response;
  }
  
}