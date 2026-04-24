<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message; // Import du modèle Message

class MessageController extends Controller
{
    // Affiche le formulaire de contact
    public function create()
    {
        return view('contact');
    }

    // Enregistre le message dans la base de données
    public function store(Request $request)
    {
        // VALIDATION (Obligatoire pour le TP)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'content' => 'required|string',
        ]);

        // Création du message
        Message::create([
            'name' => $request->name,
            'email' => $request->email,
            'content' => $request->content,
        ]);

        // Redirection avec un message de succès
        return redirect()->back()->with('success', 'Votre message a été envoyé avec succès !');
    }

    // Affiche la liste des messages reçus (pour l'admin)
    public function index()
    {
        $messages = Message::latest()->get(); // On récupère les messages du plus récent au plus ancien
        return view('messages', compact('messages'));
    }
}