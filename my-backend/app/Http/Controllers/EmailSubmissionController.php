<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmailSubmission;
use App\Mail\QrCodeMail;
use Illuminate\Support\Facades\Mail;
use Endroid\QrCode\Builder\Builder;

class EmailSubmissionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
    'email' => 'required|email',
    'type' => 'nullable|string',
]);

        // Save submission to DB
        $submission = EmailSubmission::create($validated);

        // Generate full URL for QR code (this page shows details)
        $url = route('qr.details', ['id' => $submission->id]);

        // Generate QR code image with URL embedded
        $result = Builder::create()
            ->data($url)
            ->size(300)
            ->margin(10)
            ->build();

        // Save QR image to storage
        $filename = 'qr-code-' . time() . '.png';
        $qrPath = storage_path('app/public/' . $filename);
        $result->saveToFile($qrPath);

        // Send email with QR code attached and embedded
        Mail::to($validated['email'])->send(new QrCodeMail($validated['type'], $qrPath, $url));

        return response()->json([
            'message' => 'Email with QR code sent successfully.',
            'url' => $url,
        ], 201);
    }

    // The page user will see after scanning QR code
    public function showQrDetails($id)
    {
        $submission = EmailSubmission::findOrFail($id);

        return view('qr.details', compact('submission'));
    }
}
