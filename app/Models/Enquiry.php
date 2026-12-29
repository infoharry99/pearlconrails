<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $table = 'enquiries';

    protected $fillable = [
        'full_name',
        'company_name',
        'country',
        'phone_number',
        'email_address',
        'subject',
        'message',
        'referral_source',
        'status',
        'admin_notes',
        'ip_address',
    ];
}
