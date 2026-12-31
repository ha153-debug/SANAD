<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aid extends Model
{
    use HasFactory;

    protected $fillable = ['orphan_id', 'sponsorship_id', 'need_id', 'type', 'value', 'aid_date', 'notes'];

    public function orphan(): BelongsTo
    {
        return $this->belongsTo(Orphan::class);
    }

    public function sponsorship(): BelongsTo
    {
        return $this->belongsTo(Sponsorship::class);
    }

    public function need()
    {
        return $this->belongsTo(Need::class);
    }
}
