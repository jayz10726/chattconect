<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogAuthenticatedActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $response = $next($request);
        $user ??= $request->user();

        $routeName = $request->route()?->getName();
        if ($user && ! in_array($routeName, ['login', 'logout'], true)) {
            $route = $request->route();
            $action = $routeName ?? $request->method();

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => $action,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'meta' => [
                    'http_method' => $request->method(),
                    'status_code' => $response->getStatusCode(),
                ],
            ]);
        }

        return $response;
    }
}
