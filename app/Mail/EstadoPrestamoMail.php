<?php

namespace App\Mail;

use App\Models\Prestamo;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EstadoPrestamoMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Prestamo $prestamo, public string $estadoAnterior)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "SIGEL · Préstamo #{$this->prestamo->id}: {$this->prestamo->estado}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.estado-prestamo');
    }
}