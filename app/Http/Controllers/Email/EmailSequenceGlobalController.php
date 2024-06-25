<?php

namespace App\Http\Controllers\Email;

use App\Http\Controllers\Controller;
use App\Models\EmailSequenceGlobal;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Http\Request;
use App\Http\Resources\Email\EmailSequenceGlobalResource;

class EmailSequenceGlobalController extends Controller
{
    public function index()
    {
        $email_sequence_global = EmailSequenceGlobal::where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->first();
        if ($email_sequence_global) {
            return new EmailSequenceGlobalResource($email_sequence_global);
        } else {
            return ApiResponse::error([], 'Email sequence setting not found');
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'footer_note' => 'nullable|string',
        ]);

        $email_sequence_global = EmailSequenceGlobal::updateOrCreate([
            'user_id' => auth()->id(),
            'agency_id' => auth()->user()->agency_id,
        ], [
            'user_id' => auth()->id(),
            'agency_id' => auth()->user()->agency_id,
            'header_image' => $request->gallery_id?'filled':null,
            'footer_note' => $request->footer_note,
        ]);
        if ($request->filled('previous_image_id')) {
            GalleryService::removeGalleryAssociations($request->previous_image_id, $email_sequence_global->id, EmailSequenceGlobal::class);
        }
        if ($request->filled('gallery_id')) {
            GalleryService::storeGalleryAssociations($request->gallery_id, $email_sequence_global->id, EmailSequenceGlobal::class);
        }

        return ApiResponse::successObject(new EmailSequenceGlobalResource($email_sequence_global), 'Settings saved successfully');
    }
    public function deleteHeaderImage(Request $request): void
    {
        if ($galleryableId = EmailSequenceGlobal::whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, EmailSequenceGlobal::class);
        }

        ApiResponse::noContent();
    }
}
