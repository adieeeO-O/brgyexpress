<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Mail\DocumentRequestSubmittedMail;
use App\Models\DocumentRequest;
use App\Services\QrCodeService;
use App\Services\SmsMockService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class DocumentRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = DocumentRequest::where('user_id', Auth::id())->orderByDesc('created_at');

        if ($request->filled('archived')) {
            $query->archived();
        } else {
            $query->whereNull('archived_at');
        }

        $requests = $query->paginate(12)->withQueryString();

        return view('resident.document_requests.index', compact('requests'));
    }

    public function create(): View
    {
        $types = config('brgyexpress.document_types');

        return view('resident.document_requests.create', compact('types'));
    }

    public function store(Request $request, SmsMockService $sms): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'document_type' => ['required', 'string', 'max:80'],
            'purpose' => ['required', 'string', 'max:2000'],
            'date_needed' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';
        $data['reference_code'] = 'TMP-'.uniqid();

        $docRequest = DocumentRequest::create($data);
        $docRequest->update([
            'reference_code' => 'BRGY-'.date('Y').'-'.str_pad((string) $docRequest->id, 5, '0', STR_PAD_LEFT),
        ]);

        try {
            Mail::to($docRequest->user->email)->send(new DocumentRequestSubmittedMail($docRequest));
        } catch (\Throwable $e) {
            report($e);
        }

        $sms->send($docRequest->user, $docRequest->user->phone, 'BrgyExpress: Your request '.$docRequest->reference_code.' was submitted. Check your email for updates.');

        return redirect()->route('resident.document-requests.show', $docRequest)->with('success', 'Request submitted successfully.');
    }

    public function show(DocumentRequest $document_request, QrCodeService $qr): View
    {
        $this->authorizeResident($document_request);

        $document_request->load(['document', 'payments']);

        $qrDataUri = null;
        $verifyUrl = null;
        if ($document_request->document) {
            $verifyUrl = route('verify.show', $document_request->document->public_id);
            $qrDataUri = $qr->dataUriForText($verifyUrl);
        }

        return view('resident.document_requests.show', [
            'documentRequest' => $document_request,
            'qrDataUri' => $qrDataUri,
            'verifyUrl' => $verifyUrl,
        ]);
    }

    /**
     * Same receipt PDF as the admin download — available after barangay approval (document row exists).
     */
    public function receipt(DocumentRequest $document_request): Response
    {
        $this->authorizeResident($document_request);

        $document_request->loadMissing(['document', 'user']);

        abort_unless($document_request->document, 404);

        $verifyUrl = route('verify.show', $document_request->document->public_id);

        $pdf = Pdf::loadView('pdf.document', [
            'documentRequest' => $document_request,
            'document' => $document_request->document,
            'verifyUrl' => $verifyUrl,
            'issuedAt' => $document_request->document->issued_at ?? now(),
        ])->setPaper('letter');

        $safeName = preg_replace('/[^A-Za-z0-9._-]+/', '-', $document_request->reference_code);

        return $pdf->download('receipt-'.$safeName.'.pdf');
    }

    protected function authorizeResident(DocumentRequest $document_request): void
    {
        abort_unless($document_request->user_id === Auth::id(), 403);
    }
}
