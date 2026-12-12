<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farmer extends Model
{
    protected $fillable = ['beneficiary_code', 'name', 'sex', 'age', 'contact', 'household_size', 'address', 'barangay', 'status', 'registered_by'];

    public function farms(): HasMany
    {
        return $this->hasMany(Farm::class);
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    public function registrar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }
}
