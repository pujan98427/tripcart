<?php

namespace App\Http\Resources\Email;

use App\Models\EmailIntegration;
use App\Models\SequenceEntry;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;

class EmailLogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $sequenceEntry = SequenceEntry::where('id', $this->sequence_entry_id)->first();
        $status = null;
        if($sequenceEntry->is_executed){
            $status = "Sent";
        } else if($sequenceEntry->executed_at == null && $sequenceEntry->execute_at < now()){
            $status = "Failed";
        }
        $emailIntegration = EmailIntegration::where('agency_id', userAgency('id'))->first();
        $customerInfo = json_decode($sequenceEntry->customer_details);
        $toName = null;
        $toEmail = $customerInfo->email;
        if($customerInfo->name){
            $toName = $customerInfo->name;
        } else{
            $user = User::where('email', $customerInfo->email)->first();
            $toName = $user->first_name . ' ' . $user->last_name;
        }
        return [
            'identifier' => Crypt::encryptString($this->id),
            'subject' => $this->subject,
            'body' => $this->body,
            'status' => $status,
            'fromEmail' => "notifications@4611886.brevosend.com",
            'fromName' => $emailIntegration->sender_name,
            'toName' => $toName,
            'toEmail' => $toEmail,
            'createdAt' => $this->created_at->format('d M Y h:i A'),
        ];
    }
}
