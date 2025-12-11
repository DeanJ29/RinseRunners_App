<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class PageController extends Controller
{
    public function about()
    {
        return view('about');
    }

    public function sendContactMessage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000',
        ]);

        // Here you would typically send an email or store the message.
        // For now, we'll just redirect back with a success message.

        return Redirect::route('about')->with('status', 'message-sent');
    }
}
