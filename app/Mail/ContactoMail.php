<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactoMail extends Mailable
{
    public function __construct(public array $datos) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            // El correo sale desde tu dominio; el cliente queda como "responder a"
            replyTo: [new Address($this->datos['email'], $this->datos['nombre'])],
            subject: 'Nuevo mensaje de contacto — ' . $this->datos['nombre'],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contacto');
    }
}