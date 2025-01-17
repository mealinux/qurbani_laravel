<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationType extends Model
{
    protected $fillable = [
        'name'
    ];

    public function donations()
    {
        return $this->belongsTo(Donation::class);
    }
}
