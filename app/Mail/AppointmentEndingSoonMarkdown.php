<?php

namespace App\Mail;

use App\Models\Personnel;
use App\Models\PersonnelAppointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentEndingSoonMarkdown extends Mailable
{
    use Queueable, SerializesModels;

    public $appointment;
    public $personnel;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(PersonnelAppointment $appointment, Personnel $personnel)
    {
        $this->appointment = $appointment;
        $this->personnel = $personnel;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->to('elssidmiraka@gmail.com')
            ->markdown('emails.human_resources.appointment_ending_soon_markdown');
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Appointment Ending Soon',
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
            view: 'emails.human_resources.appointment_ending_soon_markdown',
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
