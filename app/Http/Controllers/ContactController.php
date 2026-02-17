<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'service' => 'required|string',
            'message' => 'required|string|max:1000'
        ]);

        // In production, this would send email or save to database
        // For now, we'll just redirect with success message
        
        return redirect()->route('home')->with('success', 'Thank you! We\'ll get back to you within 2 hours during business hours.');
    }
}