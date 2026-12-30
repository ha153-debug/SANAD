<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orphan extends Model
{
    protected $fillable = [
        'full_name',
        'birth_date',
        'gender',
        'guardian_name',
        'guardian_phone',
        'area',
        'status',
    ];

    public function sponsorships()
    {
        return $this->hasMany(Sponsorship::class);
    }

    public function needs()
    {
        return $this->hasMany(\App\Models\Need::class);
    }

    public function aids()
    {
        return $this->hasMany(\App\Models\Aid::class);
    }
}
