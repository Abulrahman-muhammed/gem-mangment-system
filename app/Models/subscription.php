<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;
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

    public static function paidAmount($filter = null)
    {
        $query = self::query();
    
        match ($filter) {
            'day' => $query->whereDate('created_at', today()),
            'week' => $query->whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ]),
            'month' => $query->whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year),
            'year' => $query->whereYear('created_at', now()->year),
            default => null,
        };
    
        return $query->sum('amount_paid');
    }
}
