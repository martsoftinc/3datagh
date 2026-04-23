<?php

// app/Models/Order.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'network',
        'size',
        'volume',
        'price',
        'recipient_number',
        'status',
        'transaction_id',
        'notes',
        'completed_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'completed_at' => 'datetime',
    ];

     public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scopes for filtering - CORRECTED
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeYesterday($query)
    {
        return $query->whereDate('created_at', today()->subDay());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('created_at', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
                     ->whereYear('created_at', now()->year);
    }

    public function scopeLastMonth($query)
    {
        return $query->whereMonth('created_at', now()->subMonth()->month)
                     ->whereYear('created_at', now()->subMonth()->year);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('recipient_number', 'LIKE', "%{$search}%")
              ->orWhere('transaction_id', 'LIKE', "%{$search}%")
              ->orWhere('notes', 'LIKE', "%{$search}%");
        });
    }
}