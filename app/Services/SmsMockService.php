<?php

namespace App\Services;

use App\Models\SmsLog;
use App\Models\User;

class SmsMockService
{
    public function send(?User $user, ?string $phone, string $message): void
    {
        SmsLog::create([
            'user_id' => $user?->id,
            'phone' => $phone ?? $user?->phone,
            'message' => $message,
        ]);
    }
}
