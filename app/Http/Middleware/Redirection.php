<?php

namespace App\Http\Middleware;

use App\Models\Feature;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Redirection
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $requestUrl = $request->url();

        $agency = agency();

        if($agency){
            $feature = Feature::where('agency_id', $agency->id)->first();
            if($feature && $feature->is_redirection_enabled){
                $redirectToUrl = $feature->redirections()->where('from', $requestUrl)->first();
                if($redirectToUrl){
                    return redirect($redirectToUrl->to, 301);
                }
            }
        }
        
        return $next($request);
    }
}
