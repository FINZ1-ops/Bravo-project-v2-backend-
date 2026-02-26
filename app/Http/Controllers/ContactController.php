<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    // POST /api/contact
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $contact = ContactMessage::create($validated);

        return response()->json([
            'message' => 'Pesan berhasil dikirim! Tim kami akan segera menghubungi kamu.',
            'data'    => $contact,
        ], 201);
    }
}
