<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DbAuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'table_name',
        'record_id',
        'event_type',
        'risk_level',
        'reason',
        'old_price',
        'new_price',
        'created_at',
    ];

    protected $casts = [
        'old_price' => 'decimal:2',
        'new_price' => 'decimal:2',
        'created_at' => 'datetime',
    ];
}
