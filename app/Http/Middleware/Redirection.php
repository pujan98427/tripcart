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

        if(!str_ends_with($requestUrl, '/')){
            $requestUrl .= '/';
        }

        $agency = agency();

        if($agency){
            $feature = Feature::where('agency_id', $agency->id)->with('redirections')->first();
            if($feature && $feature->is_redirection_enabled){
                $redirectToUrl = $feature->redirections->where('from', $requestUrl)->first();
                $redirectStatus = $redirectToUrl && $redirectToUrl->type ? json_decode($redirectToUrl->type) : 301;
                if($redirectToUrl){
                    return redirect($redirectToUrl->to, $redirectStatus->value);
                }
            }
        }
        
        return $next($request);
    }
}
