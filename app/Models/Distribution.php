<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Distribution extends Model
{
    protected $fillable = ['farmer_id', 'assistance_program_id', 'quantity', 'distribution_date', 'status', 'received_by', 'notes', 'recorded_by'];

    protected function casts(): array
    {
        return ['distribution_date' => 'date', 'quantity' => 'decimal:2'];
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }

    public function assistanceProgram(): BelongsTo
    {
        return $this->belongsTo(AssistanceProgram::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
