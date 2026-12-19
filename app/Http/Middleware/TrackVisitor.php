<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;

class TrackVisitor
{
    // Pages to skip (admin, assets, api, etc.)
    private array $skip = [
        'admin', 'lang', '_debugbar', 'favicon', 'storage', 'up',
    ];

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only track GET requests that return HTML
        if ($request->isMethod('GET') && !$request->ajax() && $response->isSuccessful()) {
            $segment = $request->segment(1) ?? '';

            $shouldSkip = false;
            foreach ($this->skip as $s) {
                if (str_starts_with($segment, $s)) {
                    $shouldSkip = true;
                    break;
                }
            }

            if (!$shouldSkip) {
                PageVisit::create([
                    'page'       => '/' . ltrim($request->path(), '/'),
                    'ip'         => $request->ip(),
                    'session_id' => $request->session()->getId(),
                    'user_agent' => substr($request->userAgent() ?? '', 0, 500),
                    'referer'    => substr($request->headers->get('referer', ''), 0, 500),
                ]);
            }
        }

        return $response;
    }
}
