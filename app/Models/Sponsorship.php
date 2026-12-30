<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sponsorship extends Model
{
    protected $fillable = [
        'sponsor_id',
        'orphan_id',
        'type',
        'amount',
        'start_date',
        'end_date',
        'status',
    ];

    public function sponsor()
    {
        return $this->belongsTo(Sponsor::class);
    }

    public function orphan()
    {
        return $this->belongsTo(Orphan::class);
    }

    public function aids()
    {
        return $this->hasMany(\App\Models\Aid::class);
    }
}
