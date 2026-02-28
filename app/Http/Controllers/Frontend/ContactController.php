<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessageMail;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Mail::to('edu@example.com')->send(new ContactMessageMail($data));
        return back()->with('success', 'تم إرسال رسالتك بنجاح ✅');

    }
}
