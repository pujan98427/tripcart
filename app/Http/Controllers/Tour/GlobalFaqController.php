<?php

namespace App\Http\Controllers\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\GlobalFaqRequest;
use App\Models\Faq;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use Symfony\Component\HttpFoundation\Response;
use Exception;
use Illuminate\Support\Facades\DB;

class GlobalFaqController extends Controller
{
    public function index()
    {
        
    }

    public function store(GlobalFaqRequest $request)
    {
        try {
            return DB::transaction(function() use ($request) {
                $agency = userAgency();
                
                // Delete existing global FAQs for the agency
                DB::table('global_faqs')->where('agency_id', $agency->id)->delete();
                Faq::where(['agency_id' => $agency->id, 'type' => 'global-faq'])->delete();
                
                // Check if 'faqs' is set in the request
                if (isset($request->faqs) && is_array($request->faqs)) {
                    // Iterate over each FAQ in the request
                    foreach ($request->faqs as $index => $faqData) {
                        // Update or create the FAQ
                        $faq = Faq::updateOrCreate(
                            [
                                'id' => $faqData['id'] ?? null,
                                'agency_id' => $agency->id,
                            ],
                            [
                                'title' => $faqData['question'],
                                'description' => isset($faqData['answer']) ? json_encode($faqData['answer']) : null,
                                'type' => 'global-faq',
                                'order' => $index + 1,
                                'user_id' => $agency->user_id,
                            ]
                        );
                        
                        // Insert into global_faqs table
                        DB::table('global_faqs')->insert([
                            'agency_id' => $agency->id,
                            'faqable_type' => Faq::class,
                            'faqable_id' => $faq->id,
                            'order' => $index + 1,
                        ]);
                    }
                }
                
                return ApiResponse::success([], "Global FAQ saved successfully.", Response::HTTP_OK);
            });
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        
    }    
}
