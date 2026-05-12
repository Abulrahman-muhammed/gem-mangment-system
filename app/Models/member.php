<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
 
class member extends Model
{
 protected $fillable = [
        'name', 'phone', 'email',
        'birthdate', 'gender', 'notes',
    ];

    protected $casts = [
        'birthdate' => 'date',
    ];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('status', 'active')
            ->latestOfMany();;
    }
}
