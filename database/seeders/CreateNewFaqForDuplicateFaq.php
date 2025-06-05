<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Trip;
use App\Models\TripFaq;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreateNewFaqForDuplicateFaq extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqableIds = TripFaq::select('faqable_id')
            ->groupBy('faqable_id')
            ->havingRaw('COUNT(DISTINCT trip_id) > 1')
            ->pluck('faqable_id');

        // Step 2: Fetch full records using Eloquent
        $faqs = TripFaq::whereIn('faqable_id', $faqableIds)
            ->orderBy('faqable_id')
            ->orderBy('trip_id')
            ->get(['faqable_id', 'trip_id', 'order'])
            ->groupBy('faqable_id');
        foreach ($faqs as $faqableId) {
            foreach ($faqableId as $index=>$faq) {
                if ($index > 0) {
                   $faq_data = Faq::where('id', $faq->faqable_id)->where('type', 'faq')->first();
                    if ($faq_data) {
                        $user = User::where('id', $faq_data->user_id)->first();
                        if ($user) {
                            $newFaq = Faq::create($faq_data->replicate()->toArray());
                            $trip = Trip::where('id', $faq->trip_id)->first();
                            TripFaq::updateOrCreate([
                                'trip_id' => $trip->id,
                                'faqable_type' => Faq::class,
                                'faqable_id' => $newFaq->id,
                            ],[
                                'order' => $faq->order
                            ]);
                        }
                    }
                }
            }
        }
    }
}
