<?php

namespace App\Http\Middleware;

use App\Models\VisitorStat;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        // Only track frontend GET requests (not admin, not assets)
        if (
            $request->isMethod('GET')
            && !$request->is('admin/*')
            && !$request->is('storage/*')
        ) {
            $today = now()->toDateString();
            $stat  = VisitorStat::firstOrCreate(['date' => $today], ['visitors' => 0, 'hits' => 0]);

            // Count every hit
            $stat->increment('hits');

            // Count unique visitors via session flag
            if (!session()->has('visitor_counted_' . $today)) {
                $stat->increment('visitors');
                session()->put('visitor_counted_' . $today, true);
            }
        }

        return $next($request);
    }
}
