<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    /**
     * Allow mass-assignment for contact form fields.
     * Update this list to match the actual DB columns for contacts.
     *
     * If you prefer to allow all (only with strong validation), use:
     * protected $guarded = [];
     */
    protected $fillable = [
        'name',
        'email',
        'message',
    ];
}
