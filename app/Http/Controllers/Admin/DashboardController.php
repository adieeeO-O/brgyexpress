<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $q = DocumentRequest::query()->whereNull('archived_at');

        $summary = [
            'total' => (clone $q)->count(),
            'pending' => (clone $q)->where('status', 'pending')->count(),
            'approved' => (clone $q)->where('status', 'approved')->count(),
            'released' => (clone $q)->where('status', 'released')->count(),
            'rejected' => (clone $q)->where('status', 'rejected')->count(),
        ];

        $recentRequests = DocumentRequest::with('user')
            ->whereNull('archived_at')
            ->latest()
            ->take(8)
            ->get();

        $pendingPayments = Payment::with(['user', 'documentRequest'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $residentsCount = User::where('role', 'resident')->where('is_active', true)->count();

        return view('admin.dashboard', compact('summary', 'recentRequests', 'pendingPayments', 'residentsCount'));
    }
}
