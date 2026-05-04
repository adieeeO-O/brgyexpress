<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $fillable = [
        'document_request_id',
        'public_id',
        'resident_name',
        'document_type',
        'issued_at',
        'pdf_path',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
        ];
    }

    public function documentRequest(): BelongsTo
    {
        return $this->belongsTo(DocumentRequest::class);
    }

    public function isVerificationValid(): bool
    {
        $req = $this->documentRequest;

        return $req && $req->status === 'released' && $req->archived_at === null;
    }
}
