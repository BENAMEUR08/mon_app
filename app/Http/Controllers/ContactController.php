<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validation simple
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required'
        ]);

        // Enregistrement dans la base
        Contact::create($validated);

        return back()->with('success', 'Message envoyé avec succès !');
    }
}
