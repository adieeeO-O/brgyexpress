<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmsLog;
use Illuminate\View\View;

class SmsLogController extends Controller
{
    public function index(): View
    {
        $logs = SmsLog::with('user')->latest()->paginate(25);

        return view('admin.sms_logs.index', compact('logs'));
    }
}
