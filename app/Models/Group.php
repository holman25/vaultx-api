<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    protected $fillable = ['name','storage_quota_mb'];

    public function users(): BelongsToMany {
        return $this->belongsToMany(User::class);
    }

    public function files(): HasMany {
        return $this->hasMany(File::class);
    }
}
