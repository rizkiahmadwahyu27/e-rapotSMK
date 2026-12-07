<?php

namespace App\Http\Middleware;

use Closure;

class checkAksesGuru
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, $akses_sebagai)
    {
        $allowedAkses = explode('|', $akses_sebagai);

        if (in_array(session('akses_sebagai'), $allowedAkses)) {
            return $next($request);
        }

        return redirect('/unauthorized');
    }
}
