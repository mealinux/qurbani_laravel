<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;
    
    protected $fillable = ['phone'];

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    protected $appends = ['status', 'total_donations_count', 'active_donations_count'];

    protected function getStatusAttribute()
    {
        $donorContacted = $this->donations()->where('status', 'donor_contacted')->first();
        if ($donorContacted) {
            return 'donor_contacted';
        }

        $idle = $this->donations()->where('status', 'idle')->first();
        if ($idle) {
            return 'idle';
        }

        return 'donation_received';
    }

    protected function getTotalDonationsCountAttribute()
    {
        return $this->donations()->count();
    }

    protected function getActiveDonationsCountAttribute()
    {
        return $this->donations()->where('status', 'idle')->count();
    }
}
