<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'gender',
        'profile_image',
        'additional_file',
        'is_merged',
        'merged_into_id',
    ];

    protected $casts = [
        'is_merged' => 'boolean',
    ];

    public function customFields(): HasMany
    {
        return $this->hasMany(ContactCustomField::class);
    }

    public function emails(): HasMany
    {
        return $this->hasMany(ContactEmail::class);
    }

    public function phones(): HasMany
    {
        return $this->hasMany(ContactPhone::class);
    }

    public function mergedInto(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'merged_into_id');
    }

    public function mergesAsMaster(): HasMany
    {
        return $this->hasMany(ContactMerge::class, 'master_contact_id');
    }

    public function mergesAsSecondary(): HasMany
    {
        return $this->hasMany(ContactMerge::class, 'secondary_contact_id');
    }
}

