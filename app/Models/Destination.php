<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    protected $fillable = ['name', 'category', 'price'];

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }
}
