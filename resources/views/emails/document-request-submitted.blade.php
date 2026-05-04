<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: sans-serif; line-height: 1.5; color: #222;">
    <h2 style="color:#0d6b4a;">BrgyExpress — Request received</h2>
    <p>Hello {{ $documentRequest->user->name }},</p>
    <p>Your document request was submitted successfully.</p>
    <table cellpadding="6" cellspacing="0" style="border-collapse:collapse;">
        <tr><td><strong>Reference</strong></td><td>{{ $documentRequest->reference_code }}</td></tr>
        <tr><td><strong>Document</strong></td><td>{{ $documentRequest->document_type }}</td></tr>
        <tr><td><strong>Date needed</strong></td><td>{{ $documentRequest->date_needed->format('M j, Y') }}</td></tr>
    </table>
    <p>You will receive another email when the barangay updates the status.</p>
    <p style="font-size:12px;color:#666;">BrgyExpress Digital Services</p>
</body>
</html>
