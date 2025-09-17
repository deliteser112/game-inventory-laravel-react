<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RequestLogging
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $rid = $request->headers->get('x-request-id') ?? Str::uuid()->toString();
        app()->instance('request_id', $rid);
        $request->headers->set('x-request-id', $rid);

        $start = microtime(true);
        $response = $next($request);
        $ms = (int) ((microtime(true) - $start) * 1000);

        Log::info('http_request', [
            'rid' => $rid,
            'method' => $request->getMethod(),
            'path' => $request->getPathInfo(),
            'status' => $response->getStatusCode(),
            'duration_ms' => $ms,
            'ip' => $request->ip(),
        ]);

        $response->headers->set('x-request-id', $rid);
        return $response;
    }
}
