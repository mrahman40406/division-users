<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DivisionUser extends Model
{
    protected $fillable = ['division_id', 'name', 'user_id', 'remarks'];

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }
}
