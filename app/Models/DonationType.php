<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationType extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name'
    ];

    public function donations()
    {
        return $this->belongsTo(Donation::class);
    }
}
