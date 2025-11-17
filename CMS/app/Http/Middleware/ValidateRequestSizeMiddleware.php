<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ValidateRequestSizeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, int $maxSize = 10240): Response
    {
        $contentLength = $request->header('Content-Length');
        
        if ($contentLength && (int) $contentLength > $maxSize * 1024) {
            Log::warning('Request size exceeded', [
                'ip' => $request->ip(),
                'size' => $contentLength,
                'max_size' => $maxSize * 1024,
                'endpoint' => $request->path(),
            ]);

            return response()->json([
                'success' => false,
                'status' => 413,
                'message' => 'Request entity too large. Maximum size is ' . $maxSize . ' KB.',
                'errors' => null,
                'data' => (object) [],
            ], 413);
        }

        return $next($request);
    }
}

