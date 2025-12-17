<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Permit extends Model
{
    use HasFactory;

    protected $fillable = [
        'permit_document_id',
        'user_id',
        'permit_types_id',
        'purpose',
        'needed_at',
        'status',
        'remarks',
        'permit_code',
    ];

    protected $casts = [
        'needed_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function permitType()
    {
        return $this->belongsTo(PermitType::class, 'permit_types_id');
    }

    public function documents()
    {
        return $this->hasMany(PermitDocument::class, 'permit_id');
    }
}
