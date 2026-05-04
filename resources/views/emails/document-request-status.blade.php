<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: sans-serif; line-height: 1.5; color: #222;">
    <h2 style="color:#0d6b4a;">BrgyExpress — Request update</h2>
    <p>Hello {{ $documentRequest->user->name }},</p>
    <p>Your request <strong>{{ $documentRequest->reference_code }}</strong> is now: <strong>{{ strtoupper($documentRequest->status) }}</strong>.</p>
    <table cellpadding="6" cellspacing="0" style="border-collapse:collapse;">
        <tr><td><strong>Document</strong></td><td>{{ $documentRequest->document_type }}</td></tr>
        @if($documentRequest->admin_notes)
            <tr><td><strong>Notes</strong></td><td>{{ $documentRequest->admin_notes }}</td></tr>
        @endif
    </table>
    <p>Please sign in to BrgyExpress to view details or your QR verification link when applicable.</p>
    <p style="font-size:12px;color:#666;">BrgyExpress Digital Services</p>
</body>
</html>
