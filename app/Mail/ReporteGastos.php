<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReporteGastos extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public $usuario,
        public $gastos,
        public $mes,
        public $total
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reporte mensual de gastos - '.$this->mes,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'correos.reporte',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
