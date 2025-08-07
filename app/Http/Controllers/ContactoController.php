<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\ContactFormMail;
use Mailtrap\MailtrapClient;
use Mailtrap\Mime\MailtrapEmail;
use Symfony\Component\Mime\Address;



class ContactoController extends Controller
{
    /**
     * Muestra el formulario de contacto.
     *
     * @return \Illuminate\View\View
     */
    public function enviarFormulario(Request $request)
    {
        $data = $request->validate([
            'nombreUsuario'   => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'mensajeUsuario'  => 'required|string',
        ]);

        Mail::to('cecofam@gmail.com')->send(new ContactFormMail($data));

        return redirect()->back()->with('success', '¡Tu mensaje ha sido enviado exitosamente!');
    }
    
}
