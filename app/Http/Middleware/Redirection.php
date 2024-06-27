<?php

namespace App\Http\Middleware;

use App\Models\Feature;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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

        Log::info("Request Url: " . $requestUrl);
        $agency = agency();

        Log::info("Agency: " . $agency);

        if($agency){
            $feature = Feature::where('agency_id', $agency->id)->with('redirections')->first();
            Log::info("Feature: " . $feature);
            if($feature && $feature->is_redirection_enabled){
                $redirectToUrl = $feature->redirections->where('from', $requestUrl)->first();
                Log::info("Redirect To Url: " . $redirectToUrl);
                $redirectStatus = $redirectToUrl && $redirectToUrl->type ? json_decode($redirectToUrl->type) : 301;
                Log::info("Redirect Status: " . $redirectStatus);
                if($redirectToUrl){
                    return redirect($redirectToUrl->to, $redirectStatus->value);
                }
            }
        }
        
        return $next($request);
    }
}
