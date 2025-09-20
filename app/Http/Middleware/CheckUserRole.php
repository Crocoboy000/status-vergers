<?php


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return mixed
     */
public function handle($request, Closure $next, $role)
{
    if (auth()->user() && auth()->user()->role !== $role) {
        return redirect('/dashboard')->with('error', 'Unauthorized Access');
    }
    return $next($request);
}

}
