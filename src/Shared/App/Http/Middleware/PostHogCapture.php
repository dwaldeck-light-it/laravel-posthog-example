<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PostHog\PostHog;
use Symfony\Component\HttpFoundation\Response;

class PostHogCapture
{
    /**
     * @param Closure(Request): Response $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user) {
            PostHog::capture([
                'distinctId' => $user->email,
                'event' => '$set',
                'properties' => [
                    '$set' => [
                        'is_beta_tester' => $user->is_beta_tester,
                    ],
                ],
            ]);
        }

        return $next($request);
    }
}
