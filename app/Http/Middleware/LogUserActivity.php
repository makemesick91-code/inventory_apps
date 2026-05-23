<?php
namespace App\Http\Middleware;
use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogUserActivity {
    public function handle(Request $request, Closure $next): Response {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void {
        if (auth()->check() && $request->isMethod('POST', 'PUT', 'PATCH', 'DELETE')) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'aksi' => $request->method() . ' ' . $request->path(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }
    }
}
