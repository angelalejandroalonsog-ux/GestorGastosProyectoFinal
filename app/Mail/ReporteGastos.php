<?php

namespace App\Mail;

use App\Models\Gasto;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReporteGastos extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  Collection<int, Gasto>  $gastos
     */
    public function __construct(
        public User $usuario,
        public Collection $gastos,
        public string $mes,
        public float $total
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

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
