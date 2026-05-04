<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\DocumentRequestStatusMail;
use App\Models\Document;
use App\Models\DocumentRequest;
use App\Services\QrCodeService;
use App\Services\SmsMockService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class DocumentRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = DocumentRequest::with(['user', 'document'])
            ->latest();

        if ($request->boolean('archived')) {
            $query->archived();
        } else {
            $query->whereNull('archived_at');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('q')) {
            $search = $request->string('q');
            $query->where(function ($q) use ($search) {
                $q->where('reference_code', 'like', '%'.$search.'%')
                    ->orWhere('full_name', 'like', '%'.$search.'%');
            });
        }

        $requests = $query->paginate(15)->withQueryString();

        return view('admin.document_requests.index', compact('requests'));
    }

    public function show(DocumentRequest $documentRequest, QrCodeService $qr)
    {
        $documentRequest->load(['user', 'document', 'payments', 'processor']);

        $qrDataUri = null;
        $verifyUrl = null;
        if ($documentRequest->document) {
            $verifyUrl = route('verify.show', $documentRequest->document->public_id);
            $qrDataUri = $qr->dataUriForText($verifyUrl);
        }

        return view('admin.document_requests.show', compact('documentRequest', 'qrDataUri', 'verifyUrl'));
    }

    public function updateNotes(Request $request, DocumentRequest $documentRequest): RedirectResponse
    {
        $data = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $documentRequest->update($data);

        return back()->with('success', 'Notes saved.');
    }

    public function approve(DocumentRequest $documentRequest, SmsMockService $sms): RedirectResponse
    {
        abort_if($documentRequest->archived_at, 404);

        $documentRequest->update([
            'status' => 'approved',
            'processed_by' => Auth::id(),
        ]);

        if (! $documentRequest->document) {
            $document = Document::create([
                'document_request_id' => $documentRequest->id,
                'public_id' => (string) Str::uuid(),
                'resident_name' => $documentRequest->full_name,
                'document_type' => $documentRequest->document_type,
                'issued_at' => now(),
            ]);

            $path = $this->storePdf($documentRequest, $document);
            $document->update(['pdf_path' => $path]);
        }

        $this->notifyStatus($documentRequest, $sms);

        return back()->with('success', 'Request approved. Receipt PDF and QR generated.');
    }

    public function reject(DocumentRequest $documentRequest, SmsMockService $sms): RedirectResponse
    {
        abort_if($documentRequest->archived_at, 404);

        $documentRequest->update([
            'status' => 'rejected',
            'processed_by' => Auth::id(),
        ]);

        $this->notifyStatus($documentRequest, $sms);

        return back()->with('success', 'Request rejected.');
    }

    public function release(DocumentRequest $documentRequest, SmsMockService $sms): RedirectResponse
    {
        abort_if($documentRequest->archived_at, 404);

        $documentRequest->update([
            'status' => 'released',
            'processed_by' => Auth::id(),
        ]);

        if ($documentRequest->document) {
            $documentRequest->document->update(['issued_at' => now()]);
        }

        $this->notifyStatus($documentRequest, $sms);

        return back()->with('success', 'Document marked as released for pickup.');
    }

    public function archive(DocumentRequest $documentRequest): RedirectResponse
    {
        abort_if($documentRequest->archived_at, 404);

        $documentRequest->update(['archived_at' => now()]);

        return redirect()->route('admin.document-requests.index')->with('success', 'Transaction archived.');
    }

    public function pdf(DocumentRequest $documentRequest): Response
    {
        $documentRequest->load('document');

        abort_unless($documentRequest->document, 404);

        $path = $this->storePdf($documentRequest, $documentRequest->document);
        $documentRequest->document->update(['pdf_path' => $path]);

        return response()->file(Storage::disk('public')->path($path), [
            'Content-Type' => 'application/pdf',
        ]);
    }

    protected function storePdf(DocumentRequest $documentRequest, Document $document): string
    {
        $documentRequest->loadMissing('user');

        $verifyUrl = route('verify.show', $document->public_id);

        $pdf = Pdf::loadView('pdf.document', [
            'documentRequest' => $documentRequest,
            'document' => $document,
            'verifyUrl' => $verifyUrl,
            'issuedAt' => $document->issued_at ?? now(),
        ])->setPaper('letter');

        $filename = 'documents/brgy-doc-'.$documentRequest->id.'-'.$document->public_id.'.pdf';
        Storage::disk('public')->put($filename, $pdf->output());

        return $filename;
    }

    protected function notifyStatus(DocumentRequest $documentRequest, SmsMockService $sms): void
    {
        try {
            Mail::to($documentRequest->user->email)->send(new DocumentRequestStatusMail($documentRequest));
        } catch (\Throwable $e) {
            report($e);
        }

        $sms->send(
            $documentRequest->user,
            $documentRequest->user->phone,
            'BrgyExpress: Request '.$documentRequest->reference_code.' is now '.$documentRequest->status.'.'
        );
    }
}
