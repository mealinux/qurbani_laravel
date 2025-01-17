<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Donation extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'donor_id',
        'donation_type_id',
        'quantity',
        'status'
    ];

    public function donationType()
    {
        return $this->hasOne(DonationType::class, 'id', 'donation_type_id');
    }

    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }
}
