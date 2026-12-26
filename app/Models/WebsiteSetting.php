<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'company_id',
        'website_name',
        'website_title',
        'tagline',
        'logo',
        'favicon',
        'description',
        'contact_email',
        'contact_phone',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'primary_color',
        'secondary_color',
        'background_color',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'whatsapp_number',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}