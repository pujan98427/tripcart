<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserToggle extends Model
{
    use HasFactory;

    public static string $onboarding = 'onboarding_wizard_hide';

    protected $table = 'user_toggles';

    protected $fillable = [
        'user_id',
        'identifier',
        'value',
        'value_type'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
