<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\View\View;

class VerifyController extends Controller
{
    public function show(string $publicId): View
    {
        $document = Document::with('documentRequest')->where('public_id', $publicId)->first();

        $valid = $document ? $document->isVerificationValid() : false;

        return view('verify.show', [
            'document' => $document,
            'valid' => $valid,
        ]);
    }
}
