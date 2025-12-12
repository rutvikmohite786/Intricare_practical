<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomFieldDefinition extends Model
{
    protected $fillable = [
        'field_name',
        'field_type',
        'field_options',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'field_options' => 'array',
    ];

    public function contactCustomFields(): HasMany
    {
        return $this->hasMany(ContactCustomField::class);
    }
}

