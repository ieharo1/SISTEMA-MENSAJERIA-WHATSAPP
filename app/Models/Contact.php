<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'notes', 'is_active'];

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }
}
