<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class subscription extends Model
{
    protected $fillable = [
        'member_id', 'offer_id', 'start_date', 'end_date',
        'amount_paid', 'status', 'payment_method', 'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }
}
