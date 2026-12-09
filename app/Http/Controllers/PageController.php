<?php

namespace App\Http\Controllers;

use App\Mail\ContactReceived;
use App\Models\Book;
use App\Models\ContactMessage;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about', ['bookCount' => Book::active()->count()]);
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function sendContact(Request $request)
    {
        // Honeypot: real visitors never fill the hidden "website" field.
        if ($request->filled('website')) {
            return back()->with('success', 'Thank you! Your message has been sent.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
        ]);

        $msg = ContactMessage::create($data);

        try {
            if ($to = setting('email')) {
                Mail::to($to)->send(new ContactReceived($msg));
            }
        } catch (Throwable $e) {
            Log::warning('Contact mail failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Thank you! Your message has been sent. We will get back to you soon.');
    }

    public function faq()
    {
        return view('pages.faq');
    }

    public function shipping()
    {
        return view('pages.shipping');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function terms()
    {
        return view('pages.terms');
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:150']]);
        Subscriber::firstOrCreate(['email' => strtolower(trim($data['email']))]);
        $message = 'Thanks for subscribing! We will keep you posted on new arrivals.';

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return back()->with('success', $message);
    }
}
