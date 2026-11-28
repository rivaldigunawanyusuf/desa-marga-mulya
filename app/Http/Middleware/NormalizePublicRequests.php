<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NormalizePublicRequests
{
    /**
     * Tutup akses langsung file .php, arahkan 301 trailing slash ke URL kanonik, dan terapkan header keamanan dasar.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (function_exists('header_remove')) {
            @header_remove('X-Powered-By');
        }

        $rawPath = parse_url((string) $request->server('REQUEST_URI', '/'), PHP_URL_PATH) ?: '/';

        if (preg_match('#\.php($|/)#i', $rawPath)) {
            abort(404);
        }

        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            if ($rawPath !== '/' && str_ends_with($rawPath, '/')) {
                $cleanPath = '/'.ltrim(rtrim($rawPath, '/'), '/');
                $query = $request->getQueryString();
                $target = $cleanPath.($query !== null && $query !== '' ? '?'.$query : '');

                return $this->withSecurityHeaders($request, redirect($target, 301));
            }
        }

        $response = $next($request);

        return $this->withSecurityHeaders($request, $response);
    }

    private function withSecurityHeaders(Request $request, Response $response): Response
    {
        $response->headers->remove('X-Powered-By');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Permissions-Policy', 'camera=(), geolocation=(), payment=(), microphone=(self)');

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self'",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data: blob:",
            "media-src 'self' blob:",
            "font-src 'self' data:",
            "connect-src 'self'",
            'frame-src https://www.google.com https://maps.google.com',
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);
        $response->headers->set('Content-Security-Policy', $csp);

        if ($request->isSecure() || app()->environment('production')) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
