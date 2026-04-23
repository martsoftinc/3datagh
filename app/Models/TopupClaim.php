<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopupClaim extends Model
{
    protected $fillable = [
        'user_id',
        'transaction_id',
        'status',
       
    ];

    protected $table = 'topup_claims';
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
