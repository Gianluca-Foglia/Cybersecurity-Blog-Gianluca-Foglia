<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validazione base (lasciamo volutamente semplice per la challenge)
        $request->validate([
            'name'     => 'required|string|min:3',
            'email'    => 'required|email',
            'password' => 'nullable|min:8',
        ]);

        // IMPLEMENTAZIONE APPOSITAMENTE VULNERABILE:
        // Aggiorna tramite mass assignment senza filtrare i campi
        $data = $request->all();

        // Se è stata inserita una password, la hashiamo
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            // se password vuota, la rimuoviamo per non sovrascrivere con null
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('profile.edit')->with('message', 'Profilo aggiornato');
    }
}
