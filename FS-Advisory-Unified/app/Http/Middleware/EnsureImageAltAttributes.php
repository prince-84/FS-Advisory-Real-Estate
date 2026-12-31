<?php

namespace App\Http\Middleware;

use App\Providers\AppServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureImageAltAttributes
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!$request->isMethod('GET') || $request->is('admin', 'admin/*')) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if ($contentType !== '' && !str_contains(strtolower($contentType), 'text/html')) {
            return $response;
        }

        $html = $response->getContent();
        if (!is_string($html) || $html === '' || stripos($html, '<img') === false) {
            return $response;
        }

        $updated = preg_replace_callback('/<img\b([^>]*)>/i', function ($matches) {
            $attrs = $matches[1];
            $hasAlt = preg_match('/\balt\s*=\s*([\'"])(.*?)\1/i', $attrs, $altMatch);

            if ($hasAlt && trim($altMatch[2]) !== '') {
                return $matches[0];
            }

            $src = '';
            if (preg_match('/\bsrc\s*=\s*([\'"])(.*?)\1/i', $attrs, $srcMatch)) {
                $src = $srcMatch[2];
            }

            $derivedAlt = e(AppServiceProvider::imgAlt($src, 'FS Real Estate Advisory Dubai'));

            if ($hasAlt) {
                $newAttrs = preg_replace('/\balt\s*=\s*([\'"])(.*?)\1/i', 'alt="' . $derivedAlt . '"', $attrs, 1);
                return '<img' . $newAttrs . '>';
            }

            return '<img alt="' . $derivedAlt . '"' . $attrs . '>';
        }, $html);

        if (is_string($updated)) {
            $response->setContent($updated);
        }

        return $response;
    }
}

