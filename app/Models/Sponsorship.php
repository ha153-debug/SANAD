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

    public function scopeActive($query)
    {
        $today = today()->toDateString();

        return $query->where('status', 'active')
            ->where('start_date', '<=', $today)
            ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', $today))
            ->whereHas('orphan', fn ($q) => $q->where('status', 'active'))
            ->whereHas('sponsor', fn ($q) => $q->where('status', 'active'));
    }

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
        return $this->hasMany(Aid::class);
    }
}
