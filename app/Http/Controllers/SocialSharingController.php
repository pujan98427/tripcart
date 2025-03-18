<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SocialSharing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SocialSharingController extends Controller
{
    public function index()
    {
        $socialSharing = SocialSharing::where('agency_id', Auth::user()->agency_id)
            ->orderBy('order')
            ->get();

        return response()->json($socialSharing);
    }

    public function update(Request $request)
    {
        $request->validate([
            'platforms' => 'required|array',
            'platforms.*.id' => 'required|exists:social_sharings,id',
            'platforms.*.enabled' => 'required|boolean',
            'platforms.*.order' => 'required|integer',
        ]);

        foreach ($request->platforms as $index => $platform) {
            SocialSharing::where('id', $platform['id'])
                ->where('agency_id', Auth::user()->agency_id)
                ->update([
                    'enabled' => $platform['enabled'],
                    'order' => $index + 1,
                ]);
        }

        return response()->json(['message' => 'Social sharing settings updated successfully']);
    }
}