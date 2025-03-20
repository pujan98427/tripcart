<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SocialSharing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SocialSharingController extends Controller
{
    protected $defaultPlatforms = [
        ['name' => 'Facebook', 'order' => 1],
        ['name' => 'Twitter', 'order' => 2],
        ['name' => 'Pinterest', 'order' => 3],
        ['name' => 'LinkedIn', 'order' => 4],
        ['name' => 'WhatsApp', 'order' => 5],
        ['name' => 'Reddit', 'order' => 6],
        ['name' => 'Telegram', 'order' => 7],
        ['name' => 'Email', 'order' => 8],
    ];

    public function index()
    {
        $socialSharing = SocialSharing::where('agency_id', Auth::user()->agency_id)
            ->orderBy('order')
            ->get();

        if ($socialSharing->isEmpty()) {
            DB::beginTransaction();
            try {
                foreach ($this->defaultPlatforms as $platform) {
                    SocialSharing::create([
                        'agency_id' => Auth::user()->agency_id,
                        'name' => $platform['name'],
                        'enabled' => true,
                        'order' => $platform['order'],
                    ]);
                }
                DB::commit();

                $socialSharing = SocialSharing::where('agency_id', Auth::user()->agency_id)
                    ->orderBy('order')
                    ->get();
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['error' => 'Failed to create default platforms'], 500);
            }
        }

        return response()->json($socialSharing);
    }

    public function update(Request $request)
    {
        $request->validate([
            'platforms' => 'required|array',
            'platforms.*.id' => 'required|exists:social_sharing,id',
            'platforms.*.enabled' => 'required|boolean',
            'platforms.*.order' => 'required|integer',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->platforms as $index => $platform) {
                SocialSharing::where('id', $platform['id'])
                    ->where('agency_id', Auth::user()->agency_id)
                    ->update([
                        'enabled' => $platform['enabled'],
                        'order' => $index + 1,
                    ]);
            }
            DB::commit();

            return response()->json([
                'message' => 'Social sharing settings updated successfully',
                'data' => SocialSharing::where('agency_id', Auth::user()->agency_id)
                    ->orderBy('order')
                    ->get()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to update platforms'], 500);
        }
    }
}