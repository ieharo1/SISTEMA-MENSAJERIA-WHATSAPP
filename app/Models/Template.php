<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Template extends Model
{
    protected $fillable = ['name', 'content', 'category', 'is_active'];

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}
