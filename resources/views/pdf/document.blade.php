<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11pt; color: #222; }
        .box { border: 1px dashed #333; padding: 14px 16px; max-width: 520px; margin: 0 auto; }
        .label { color: #444; font-size: 9pt; text-transform: uppercase; letter-spacing: 0.03em; }
        .val { font-size: 11pt; margin-bottom: 10px; }
        .ref { font-size: 14pt; font-weight: bold; letter-spacing: 0.02em; }
        hr { border: none; border-top: 1px solid #ccc; margin: 12px 0; }
        .fine { font-size: 8pt; color: #555; margin-top: 14px; line-height: 1.35; }
    </style>
</head>
<body>
    <div class="box">
        <div class="label">Document request receipt</div>
        <div class="ref">{{ $documentRequest->reference_code }}</div>
        <hr>
        <table width="100%" cellspacing="0" cellpadding="0">
            <tr>
                <td class="label" width="38%">Resident</td>
                <td class="val">{{ $documentRequest->full_name }}</td>
            </tr>
            <tr>
                <td class="label">Registered email</td>
                <td class="val">{{ $documentRequest->user->email ?? '—' }}</td>
            </tr>
            <tr>
                <td class="label">Address</td>
                <td class="val">{{ $documentRequest->address }}</td>
            </tr>
            <tr>
                <td class="label">Document</td>
                <td class="val">{{ $documentRequest->document_type }}</td>
            </tr>
            <tr>
                <td class="label">Purpose</td>
                <td class="val">{{ $documentRequest->purpose }}</td>
            </tr>
            <tr>
                <td class="label">Date needed</td>
                <td class="val">{{ $documentRequest->date_needed->format('M j, Y') }}</td>
            </tr>
            <tr>
                <td class="label">Request submitted</td>
                <td class="val">{{ $documentRequest->created_at->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</td>
            </tr>
            <tr>
                <td class="label">Status (when printed)</td>
                <td class="val">{{ strtoupper($documentRequest->status) }}</td>
            </tr>
            <tr>
                <td class="label">Receipt printed</td>
                <td class="val">{{ $issuedAt->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</td>
            </tr>
            <tr>
                <td class="label">Verification ID</td>
                <td class="val" style="font-size:9pt;">{{ $document->public_id }}</td>
            </tr>
        </table>
        <p class="fine">This PDF is a transaction receipt for the resident online request. Official release and pickup follow barangay procedures. Online check: {{ $verifyUrl }}</p>
    </div>
</body>
</html>
