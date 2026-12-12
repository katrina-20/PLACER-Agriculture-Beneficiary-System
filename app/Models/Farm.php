<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Farm extends Model
{
    protected $fillable = ['farmer_id', 'crop_type', 'area_ha', 'location', 'season', 'notes'];

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }
}
