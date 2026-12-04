<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactoRecebido extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array{nome: string, email: string, assunto: string, mensagem: string}  $dados
     */
    public function __construct(public array $dados)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Novo contacto do site: '.$this->dados['assunto'],
            replyTo: [$this->dados['email']],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contacto',
        );
    }
}
