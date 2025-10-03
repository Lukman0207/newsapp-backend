<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WebAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is already authenticated
        if (auth()->check()) {
            return $next($request);
        }
        
        // Check if user is authenticated via token (for web interface)
        $token = $request->cookie('auth_token') ?: $request->header('Authorization');
        
        if ($token) {
            // Remove 'Bearer ' prefix if present
            if (str_starts_with($token, 'Bearer ')) {
                $token = substr($token, 7);
            }
            
            try {
                $personalAccessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($token);
                if ($personalAccessToken) {
                    $user = $personalAccessToken->tokenable;
                    if ($user) {
                        auth()->login($user);
                        // Set session to persist authentication
                        session(['user_id' => $user->id]);
                    }
                }
            } catch (\Exception $e) {
                // Token invalid, continue without auth
                \Log::info('WebAuth token error: ' . $e->getMessage());
            }
        }
        
        return $next($request);
    }
}
