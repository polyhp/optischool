<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BulletinMail extends Mailable
{
    use Queueable, SerializesModels;

    public $student;
    public $ecoleName;
    public $pdfContent;
    public $pdfName;
    public $loginUrl;

    public function __construct($student, $ecoleName, $pdfContent, $pdfName)
    {
        $this->student = $student;
        $this->ecoleName = $ecoleName;
        $this->pdfContent = $pdfContent;
        $this->pdfName = $pdfName;
        $this->loginUrl = route('login');
    }

    public function build()
    {
        return $this->subject('Bulletin de notes - ' . $this->student->NomApprenant . ' ' . $this->student->PrenomApprenant)
                    ->view('emails.bulletin')
                    ->attachData($this->pdfContent, $this->pdfName, [
                        'mime' => 'application/pdf',
                    ]);
    }
}
