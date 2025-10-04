<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QrCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $type;
    public $qrCodePath;
    public $url;
    public $cid;

    public function __construct($type, $qrCodePath, $url)
    {
        $this->type = $type;
        $this->qrCodePath = $qrCodePath;
        $this->url = $url;
    }

    public function build()
    {
        // Embed QR image and get CID
        $this->withSwiftMessage(function ($message) {
            $this->cid = $message->embed(\Swift_Image::fromPath($this->qrCodePath));
        });

        return $this->subject('Your QR Code is Ready!')
            ->markdown('emails.qr_code')
            ->with([
                'type' => $this->type,
                'qrCodeImage' => $this->cid,
                'url' => $this->url,
            ])
            ->attach($this->qrCodePath, [
                'as' => 'qr-code.png',
                'mime' => 'image/png',
            ]);
    }
}
