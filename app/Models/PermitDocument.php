<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermitDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'permit_id',
        'filename',
        'filepath',
        'filetype',
    ];

    // Relationships
    public function permit()
    {
        return $this->belongsTo(Permit::class, 'permit_id');
    }
}
