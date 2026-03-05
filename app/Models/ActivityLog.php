<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    // Disable Laravel's automatic timestamps since we use 'time' column
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'name',
        'role',
        'action',
        'description',
        'time',
        'ip_address',
        'user_agent',
        'metadata',
    ];

    protected $casts = [
        'time' => 'datetime',
        'metadata' => 'array',
    ];
}
