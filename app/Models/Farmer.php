<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farmer extends Model
{
    protected $fillable = [
        'beneficiary_code', 'name', 'sex', 'age', 'contact', 'household_size', 'address', 'rsbsa_form_path', 'national_id_path', 'barangay_certification_path',
        'tax_declaration_path', 'registration_fee', 'registration_fee_paid', 'approval_status', 'rejection_reason',
        'reviewed_by', 'reviewed_at', 'hard_copy_sent_at', 'barangay', 'status', 'registered_by',
    ];

    protected function casts(): array
    {
        return [
            'registration_fee_paid' => 'boolean',
            'reviewed_at' => 'datetime',
            'hard_copy_sent_at' => 'datetime',
        ];
    }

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
