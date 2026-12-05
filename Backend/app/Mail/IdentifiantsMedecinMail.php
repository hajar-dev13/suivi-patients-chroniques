<?php

namespace App\Mail;

use App\Models\Medecin;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class IdentifiantsMedecinMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Medecin $medecin,
        public string $motDePasse,
        public bool $reinitialisation = false
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->reinitialisation
                ? '[Suivi Patients] Vos nouveaux identifiants'
                : '[Suivi Patients] Votre compte médecin',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.identifiants-medecin');
    }
}