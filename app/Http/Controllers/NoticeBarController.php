<?php

namespace App\Http\Controllers;
use App\Http\Requests\NoticeBarRequest;
use App\Models\NoticeBar;
use Illuminate\Http\Request;

class NoticeBarController extends Controller
{
    public function index()
    {
        $agencyId = userAgency('id');
        $noticeBar = NoticeBar::where('agency_id', $agencyId)->first();

        if (!$noticeBar) {
            $noticeBar = NoticeBar::create([
                'agency_id' => $agencyId,
                'title' => '',
                'button_label' => '',
                'button_link' => '',
                'open_in_new_tab' => false,
                'background_color' => '#000000',
            ]);
        }

        return response()->json($noticeBar);
    }

    public function store(NoticeBarRequest $request)
    {
        try {
            $validated = $request->validated();
            $agencyId = userAgency('id');
            
            $noticeBar = NoticeBar::updateOrCreate(
                ['agency_id' => $agencyId],
                $validated
            );

            return response()->json($noticeBar, 201);
        } catch (\Exception $e) {
            \Log::error('Notice Bar Error: ' . $e->getMessage());
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function update(NoticeBarRequest $request, $id)
    {
        try {
            $validated = $request->validated();
            
            $noticeBar = NoticeBar::where('agency_id', userAgency('id'))
                ->where('id', $id)
                ->firstOrFail();

            $noticeBar->update($validated);
            
            return response()->json($noticeBar);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
