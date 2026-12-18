<?php

namespace App\Http\Middleware;

use App\Models\Settings;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckIfUserHaveSettings
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //get user id first
          $loggedInUser=(int)Auth::user()->id;
        //settings will be check by getting number of records in setting table
        //if user who have setting and who is logged in have settings
        //redirect to homepage
        $countUsers=Settings::where('user_of_setting','=',$loggedInUser)->count();
        if((int)$countUsers===0){
            return redirect()->route('homepage')->with('error',"User don't have any setting.");
        }
        return $next($request);
    }
}
