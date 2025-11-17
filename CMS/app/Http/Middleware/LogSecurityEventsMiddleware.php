<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogSecurityEventsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Log security events based on response status
        if (config('security.logging.enabled', true)) {
            $this->logSecurityEvent($request, $response);
        }

        return $response;
    }

    /**
     * Log security-related events
     */
    private function logSecurityEvent(Request $request, Response $response): void
    {
        $statusCode = $response->getStatusCode();

        if ($statusCode === 401 && config('security.logging.log_failed_attempts', true)) {
            Log::warning('Failed authentication attempt', [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'endpoint' => $request->path(),
                'method' => $request->method(),
                'timestamp' => now()->toIso8601String(),
            ]);
        }

        if ($statusCode === 403) {
            Log::warning('Forbidden access attempt', [
                'ip' => $request->ip(),
                'user_id' => $request->user()?->id,
                'user_agent' => $request->userAgent(),
                'endpoint' => $request->path(),
                'method' => $request->method(),
                'timestamp' => now()->toIso8601String(),
            ]);
        }

        if ($statusCode === 422 && config('security.logging.log_suspicious_activity', true)) {
            $errors = json_decode($response->getContent(), true)['errors'] ?? null;
            if ($errors) {
                Log::info('Validation errors', [
                    'ip' => $request->ip(),
                    'user_id' => $request->user()?->id,
                    'endpoint' => $request->path(),
                    'errors' => $errors,
                    'timestamp' => now()->toIso8601String(),
                ]);
            }
        }

        if ($statusCode >= 500) {
            Log::error('Server error occurred', [
                'ip' => $request->ip(),
                'user_id' => $request->user()?->id,
                'endpoint' => $request->path(),
                'method' => $request->method(),
                'status_code' => $statusCode,
                'timestamp' => now()->toIso8601String(),
            ]);
        }
    }
}

