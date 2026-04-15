<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    protected $fillable = [
        'type',
        'name',
        'email',
        'company',
        'budget',
        'referral_name',
        'message',
    ];
}
