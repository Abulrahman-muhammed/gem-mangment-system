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


    // get the total number of members 
    public static function total_members()
    {
        return self::count();
    }
    // get the total number of male members
    public static function genderCount($filter = null)
    {
        $query = self::query();
    
        match ($filter) {
            'male' => $query->where('gender', 'male'),
            'female' => $query->where('gender', 'female'),
            default => null,
        };
    
        return $query->count();
    }


    
    
}
