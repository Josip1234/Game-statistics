<?php

namespace App\Http\Middleware;

use App\Models\Genre;
use App\Models\Platform;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckGenresPlatformsNullValues
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $number_of_genres=Genre::count();
        $number_of_platforms=Platform::count();
        if(($number_of_genres <= 1) || ($number_of_platforms <=1) ){
            return redirect()->route('profile.game.homepage')->with('error','There is no enough platform or genres records.');
        }
        return $next($request);
    }
}
