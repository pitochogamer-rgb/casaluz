<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactoRequest;
use App\Mail\ContactoRecebido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactoController extends Controller
{
    public function index(): View
    {
        return view('contactos.index');
    }

    public function enviar(ContactoRequest $request): RedirectResponse
    {
        $dados = $request->validated();

        Mail::to(config('casaluz.email_contacto'))->send(new ContactoRecebido($dados));

        return redirect()
            ->route('contactos.index')
            ->with('sucesso', 'Mensagem enviada com sucesso. Responderemos para '.$dados['email'].'.');
    }
}
