<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMerge extends Model
{
    protected $fillable = [
        'master_contact_id',
        'secondary_contact_id',
        'merge_details',
    ];

    protected $casts = [
        'merge_details' => 'array',
    ];

    public function masterContact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'master_contact_id');
    }

    public function secondaryContact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'secondary_contact_id');
    }
}

