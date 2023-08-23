<?php

namespace App\Mail\RegistrationProcess;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdmissionConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $studyPrograms;
    public $scholarships;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($application, $studyPrograms, $scholarships)
    {
        $this->application = $application;
        $this->studyPrograms = $studyPrograms;
        $this->scholarships = $scholarships;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.registration_process.admission_confirmation_mail')
            ->attach(public_path('Broshura_Akademike_BEDER_Bursa_Programe_Bachelor_Master_2023.pdf'));
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Admission Confirmation Mail',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'view.name',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
