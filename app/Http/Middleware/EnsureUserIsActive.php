<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public const INACTIVE_MESSAGE = 'Akun Anda telah dinonaktifkan oleh administrator. Silakan hubungi admin.';

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isActive()) {
            Auth::guard('web')->logout();

            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                $request->session()->flash('account_inactive', self::INACTIVE_MESSAGE);
            }

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => self::INACTIVE_MESSAGE,
                    'account_inactive' => true,
                ], 403);
            }

            return redirect()->route('login');
        }

        return $next($request);
    }
}
