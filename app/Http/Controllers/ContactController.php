<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|string',
            'subject' => 'nullable|string',
        ]);

        // Untuk portfolio: belum simpan ke DB
        // Nanti bisa upgrade ke database / email

        return back()->with('success', 'Thank you! Your message has been sent.');
    }
}
