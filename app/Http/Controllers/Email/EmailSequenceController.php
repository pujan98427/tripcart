<?php

namespace App\Http\Controllers\Email;

use App\Http\Controllers\Controller;
use App\Http\Requests\Email\StoreSequenceRequest;
use App\Http\Resources\Email\EmailSequenceResource;
use App\Models\EmailSequenceEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmailSequenceController extends Controller
{
    public function index()
    {
        return EmailSequenceResource::collection(EmailSequenceEmail::where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->get());
    }

    public function store(StoreSequenceRequest $request)
    {
        $sequence = EmailSequenceEmail::create([
            'user_id' => auth()->user()->id,
            'agency_id' => auth()->user()->agency_id,
            'subject' => $request->subject,
            'body' => $request->body,
            'trigger_timing' => $request->trigger_timing,
            'trigger_duration' => $request->trigger_duration,
            'trigger_unit' => $request->trigger_unit,
            'is_active' => $request->is_active,
        ]);
        return response()->json(new EmailSequenceResource($sequence), 200);
    }

    public function activate(string $slug)
    {
        $sequence = EmailSequenceEmail::where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->where('slug', $slug)->first();

        if (!$sequence) {
            return response()->json([
                'message' => 'Sequence does not exits'
            ], 404);
        }
        //text to display in the toast message
        $text = $sequence->is_active ? 'deactivated' : 'activated';

        $sequence->is_active = !$sequence->is_active;
        $sequence->save();

        return response()->json([
            'message' => "Email sequence $text successfully"
        ], 200);
    }

    public function destroy(string $slug)
    {
        $sequence = EmailSequenceEmail::where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->where('slug', $slug)->first();

        if (!$sequence) {
            return response()->json([
                'message' => 'Sequence does not exits'
            ], 404);
        }

        try {
            DB::transaction(function () use ($sequence) {
                $sequence->delete();
            });

            return response()->json([], 204);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Unable to delete email sequence'
            ], 400);
        }
    }
}
