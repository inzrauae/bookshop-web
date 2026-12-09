<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackOrderController extends Controller
{
    public function index(Request $request)
    {
        $order = null;
        $searched = false;

        if ($request->filled('order_number') || $request->filled('contact')) {
            $request->validate([
                'order_number' => ['required', 'string', 'max:30'],
                'contact' => ['required', 'string', 'max:150'],
            ], [], ['contact' => 'email or phone']);

            $searched = true;
            $contact = trim($request->input('contact'));
            $digits = preg_replace('/\D+/', '', $contact);

            $candidate = Order::with('items')->where('order_number', strtoupper(trim($request->input('order_number'))))->first();
            if ($candidate) {
                $emailMatch = strcasecmp($candidate->email, $contact) === 0;
                $phoneDigits = preg_replace('/\D+/', '', $candidate->phone);
                $phoneMatch = strlen($digits) >= 9 && substr($phoneDigits, -9) === substr($digits, -9);
                if ($emailMatch || $phoneMatch) {
                    $order = $candidate;
                }
            }
        }

        return view('pages.track', compact('order', 'searched'));
    }
}
