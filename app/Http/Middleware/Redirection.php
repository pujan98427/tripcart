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
        $requestUrl = request()->url();
        if (!str_ends_with($requestUrl, '/')) {
            $requestUrl .= '/';
        }
        $requestUrl = str_replace(array("http://", "https://"), "", $requestUrl);
        $feature = Feature::filterByAgency()
            ->whereHas('redirections', function ($query) use($requestUrl){
                $query->whereRaw("REPLACE(`from`, 'http://', '') = ?", [$requestUrl])
                ->orWhereRaw("REPLACE(`from`, 'https://', '') = ?", [$requestUrl]);
            })
            ->with(['redirections' => function ($query) use($requestUrl){
                $query->whereRaw("REPLACE(`from`, 'http://', '') = ?", [$requestUrl])
                ->orWhereRaw("REPLACE(`from`, 'https://', '') = ?", [$requestUrl]);
            }])
            ->first();

            Log::info('Feature: '.json_encode([
                'feature' => $feature,
                'requestUrl' => $requestUrl,
                'agency_id'=> agency('id')
            ]));

        if($feature && $feature->is_redirection_enabled){
            $redirectUrl = $feature->redirections[0]->to;
            $redirectType = $feature->redirections[0]->type;
            $redirectStatusCode = $redirectType?json_decode($feature->redirections[0]->type)->value:301;
            if($redirectUrl && $redirectStatusCode){
                return redirect($redirectUrl, $redirectStatusCode);
            }
        }
        
        return $next($request);
    }
}
