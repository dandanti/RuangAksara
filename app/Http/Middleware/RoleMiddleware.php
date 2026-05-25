<?php
 
namespace App\Http\Middleware;
 
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
 
class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * @param string $role  'peminjam' | 'petugas' | 'admin'
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            session(['intended_url' => $request->url()]);
 
            $loginRoute = match ($role) {
                'petugas' => 'login.petugas',
                'admin'   => 'login.admin',
                default   => 'login.peminjam',
            };
 
            return redirect()->route($loginRoute)
                ->with('error', 'Silakan masuk terlebih dahulu.');
        }
 
        if (Auth::user()->role !== $role) {
            abort(403, 'Akses tidak diizinkan untuk role kamu.');
        }
 
        return $next($request);
    }
}
 