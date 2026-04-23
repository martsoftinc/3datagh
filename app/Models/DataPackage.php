<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DataPackage extends Model
{
    use HasFactory, SoftDeletes;

    Protected $table = 'data_packages';

    protected $fillable = [
        'network',       
        'size',
        'price',
        'volume',
        'is_active',
        'sort_order',
        'description'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    // Network constants (4 networks as requested)
    const NETWORK_MTN = 'mtn';
    const NETWORK_TELECEL = 'telecel';
    const NETWORK_AIRTELTIGO = 'airteltigo';
    #const NETWORK_AIRTEL_BIGTIME = 'airtel-bigtime';
    #const NETWORK_AIRTEL_ISHARE = 'airtel-ishare';

    public static function getNetworks()
    {
        return [
            self::NETWORK_MTN => 'MTN',
            self::NETWORK_TELECEL => 'Telecel',
            self::NETWORK_AIRTELTIGO => 'AirtelTigo',
            #self::NETWORK_AIRTEL_ISHARE => 'Airtel iShare',
        ];
    }

    public function getFormattedPriceAttribute()
    {
        return '₵ ' . number_format($this->price, 2);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByNetwork($query, $network)
    {
        return $query->where('network', $network);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('price');
    }
}