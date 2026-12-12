<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssistanceProgram extends Model
{
    protected $fillable = ['program_name', 'item', 'release_date', 'quantity', 'unit', 'status', 'notes', 'created_by'];

    protected function casts(): array
    {
        return ['release_date' => 'date', 'quantity' => 'decimal:2'];
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }
}
