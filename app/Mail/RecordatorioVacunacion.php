<?php

namespace App\Mail;

use App\Models\Vacunacion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RecordatorioVacunacion extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Vacunacion $vacunacion)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Recordatorio: '.$this->vacunacion->nombreTipo().' de '.$this->vacunacion->mascota->nombre,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.recordatorio-vacunacion');
    }
}
