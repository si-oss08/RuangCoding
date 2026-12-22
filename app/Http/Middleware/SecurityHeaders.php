<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $devHttp = [];
        $devWs = [];

        if (app()->environment('local')) {
            foreach ([5173, 5174, 5175] as $port) {
                // Hanya host Vite yang valid sebagai sumber CSP; literal IPv6 ditolak browser.
                foreach (['localhost', '127.0.0.1'] as $host) {
                    $devHttp[] = "http://{$host}:{$port}";
                    $devWs[] = "ws://{$host}:{$port}";
                }
            }
        }

        $devSources = $devHttp ? ' '.implode(' ', $devHttp) : '';
        $devConnect = ($devHttp || $devWs) ? ' '.implode(' ', array_merge($devHttp, $devWs)) : '';

        $csp = implode('; ', [
            "default-src 'self'",
            // 'unsafe-eval' diperlukan build standar Alpine.js (evaluasi ekspresi x-data).
            "script-src 'self' 'unsafe-inline' 'unsafe-eval'{$devSources}",
            "style-src 'self' 'unsafe-inline'{$devSources}",
            "img-src 'self' data: https:",
            "font-src 'self' data:{$devSources}",
            "connect-src 'self'{$devConnect}",
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Content-Security-Policy', $csp);

        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
