<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menambah header keamanan ke setiap response.
 * Didaftarkan di bootstrap/app.php (lihat file tersebut di repo ini).
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Cegah halaman ditanam di iframe situs lain (clickjacking).
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        // Browser tidak menebak tipe konten (MIME sniffing).
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        // Batasi informasi URL asal yang dikirim ke situs lain.
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        // Matikan fitur browser yang tidak dipakai aplikasi ini.
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        // Batasi sumber script/style/gambar. Tailwind CDN diizinkan
        // karena layout memuatnya; hapus izin ini bila pindah ke Vite.
        $response->headers->set('Content-Security-Policy',
            "default-src 'self'; "
            . "script-src 'self' https://cdn.tailwindcss.com 'unsafe-inline'; "
            . "style-src 'self' 'unsafe-inline'; "
            . "img-src 'self' data:; font-src 'self' data:; "
            . "base-uri 'self'; form-action 'self'; frame-ancestors 'self'");

        // HSTS hanya saat HTTPS, memaksa browser selalu memakai HTTPS.
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security',
                'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
