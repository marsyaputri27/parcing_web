<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'ticket_type',
        'company_name',
        'address',
        'phone',
        'email',
        'logo',
    ];
}
