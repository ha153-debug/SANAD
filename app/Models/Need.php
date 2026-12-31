<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Need extends Model
{
    use HasFactory;

    protected $fillable = ['orphan_id', 'type', 'description', 'priority', 'status', 'reported_at'];

    public function orphan(): BelongsTo
    {
        return $this->belongsTo(Orphan::class);
    }

    public function aids()
    {
        return $this->hasMany(Aid::class);
    }
}
