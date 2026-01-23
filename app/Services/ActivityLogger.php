<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public static function log($action, $description, $metadata = null)
    {
        $user = Auth::user();
        ActivityLog::create([
            'user_id'    => $user ? $user->id : null,
            'name'       => $user ? $user->name : 'guest',
            'role'       => $user ? ($user->role ?? 'user') : 'guest',
            'action'     => $action,
            'description' => $description,
            'time'       => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'metadata'   => $metadata ? json_encode($metadata) : null,
        ]);
    }
}
