<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = Auth::user();

        $recentRequests = DocumentRequest::where('user_id', $user->id)
            ->whereNull('archived_at')
            ->latest()
            ->take(5)
            ->get();

        $counts = [
            'pending' => DocumentRequest::where('user_id', $user->id)->whereNull('archived_at')->where('status', 'pending')->count(),
            'approved' => DocumentRequest::where('user_id', $user->id)->whereNull('archived_at')->where('status', 'approved')->count(),
            'released' => DocumentRequest::where('user_id', $user->id)->whereNull('archived_at')->where('status', 'released')->count(),
            'rejected' => DocumentRequest::where('user_id', $user->id)->whereNull('archived_at')->where('status', 'rejected')->count(),
        ];

        return view('resident.dashboard', compact('recentRequests', 'counts'));
    }
}
