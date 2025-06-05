<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripInquiryForm extends Model
{
    use HasFactory, Cacheable;
    protected $fillable = ['agency_id', 'custom_form_id', 'button_label', 'button_label_mobile', 'selected_inquiry_button', 'inquiry_button_link_new_tab', 'button_link'];

    public function CustomForm()
    {
        return $this->belongsTo(CustomForm::class);
    }

    public function scopeFilterByAgency($query)
    {
        return $query->where('agency_id', agency('id'));     
    }
}
