<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use ReturnTypeWillChange;
use Symfony\Component\HttpFoundation\Response;

class ValidateUrl
{
    /**
     * Handle an incoming request.
     *
     * 
     *Creamos el validate con comando de laravel 
      *php artisan make:middleware ValidateUrl
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //comprobar si la url es valida antes de subirse 
        // si no es valida
        //return y mensaje de eror 
        $url = $request -> input('img_url');
        if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)){
            return redirect('/')  ->with('error', 'Error, URL incorrecta');
        }
        return $next($request);
    }
}
