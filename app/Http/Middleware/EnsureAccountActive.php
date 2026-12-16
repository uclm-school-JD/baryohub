<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
class EnsureAccountActive {
    public function handle(Request $request, Closure $next): Response {
        if ($request->user() && $request->user()->is_active !== null && ! $request->user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['email'=>'Account is disabled. Contact the administrator.']);
        }
        return $next($request);
    }
}
