<?php

namespace App\Mail;

use App\Models\Prestamo;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PrestamoVencidoMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Prestamo $prestamo)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "SIGEL · Préstamo #{$this->prestamo->id} vencido");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.prestamo-vencido',
            with: ['diasAtraso' => (int) $this->prestamo->fecha_fin->diffInDays(now())],
        );
    }
}