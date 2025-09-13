<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMedia extends Model
{
    public function companies(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
