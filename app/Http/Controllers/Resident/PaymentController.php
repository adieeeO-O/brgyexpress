<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Models\Payment;
use App\Services\SmsMockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $payments = Payment::where('user_id', Auth::id())
            ->with('documentRequest')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('resident.payments.index', compact('payments'));
    }

    public function create(Request $request): View
    {
        $requestIds = DocumentRequest::where('user_id', Auth::id())
            ->whereNull('archived_at')
            ->orderByDesc('created_at')
            ->get();

        $prefill = $request->integer('document_request_id');

        return view('resident.payments.create', compact('requestIds', 'prefill'));
    }

    public function store(Request $request, SmsMockService $sms): RedirectResponse
    {
        $data = $request->validate([
            'document_request_id' => ['nullable', 'exists:document_requests,id'],
            'method' => ['required', 'in:gcash,paymaya'],
            'reference_number' => ['required', 'string', 'max:64'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);

        if (! empty($data['document_request_id'])) {
            $dr = DocumentRequest::findOrFail($data['document_request_id']);
            abort_unless($dr->user_id === Auth::id(), 403);
        }

        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';

        Payment::create($data);

        $sms->send(Auth::user(), Auth::user()->phone, 'BrgyExpress: Payment record submitted. Ref: '.$data['reference_number'].'. Awaiting manual verification.');

        return redirect()->route('resident.payments.index')->with('success', 'Payment details submitted for verification.');
    }
}
