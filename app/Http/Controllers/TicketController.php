<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'ticket_type' => 'required|in:VIP,Standard',
        ]);

        $order_id = 'PP-' . strtoupper(Str::random(8));
        $price = $request->ticket_type === 'VIP' ? 100000 : 50000;

        session(['booking_data' => [
            'name' => $request->name,
            'ticket_type' => $request->ticket_type,
            'price' => $price,
        ]]);

        return redirect()->route('ticket.payment', ['order_id' => $order_id]);
    }

    public function payment($order_id)
    {
        $booking_data = session('booking_data');
        if (!$booking_data) {
            return redirect()->route('home');
        }

        return view('payment', compact('order_id', 'booking_data'));
    }

    public function processPayment(Request $request, $order_id)
    {
        $booking_data = session('booking_data');
        if (!$booking_data) {
            return redirect()->route('home');
        }

        $ticket = Ticket::create([
            'order_id' => $order_id,
            'name' => $booking_data['name'],
            'ticket_type' => $booking_data['ticket_type'],
            'price' => $booking_data['price'],
            'qr_code_token' => Str::uuid()->toString(),
            'status' => 'valid',
        ]);

        session()->forget('booking_data');

        return redirect()->route('ticket.success', ['order_id' => $order_id]);
    }

    public function success($order_id)
    {
        $ticket = Ticket::where('order_id', $order_id)->firstOrFail();
        return view('success', compact('ticket'));
    }

    public function verify($token)
    {
        $ticket = Ticket::where('qr_code_token', $token)->first();

        if (!$ticket) {
            return view('verify', ['status' => 'invalid', 'message' => 'Tiket tidak ditemukan atau tidak valid.']);
        }

        if ($ticket->status === 'used') {
            return view('verify', [
                'status' => 'used',
                'message' => "QR Code ini sudah digunakan atas nama {$ticket->name} dengan ID {$ticket->order_id}",
                'ticket' => $ticket
            ]);
        }

        $ticket->update(['status' => 'used']);

        return view('verify', [
            'status' => 'success',
            'message' => 'Terima kasih sudah order! Selamat menikmati konser Peterpan!',
            'ticket' => $ticket
        ]);
    }

    // Admin Methods
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($credentials['email'] === 'admin@peterpan.com' && $credentials['password'] === 'password') {
            session(['is_admin' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function dashboard()
    {
        if (!session('is_admin')) {
            return redirect()->route('admin.login');
        }

        $tickets = Ticket::latest()->get();
        
        $stats = [
            'total_tickets' => $tickets->count(),
            'total_revenue' => $tickets->sum('price'),
            'vip_count' => $tickets->where('ticket_type', 'VIP')->count(),
            'standard_count' => $tickets->where('ticket_type', 'Standard')->count(),
        ];

        return view('admin.dashboard', compact('tickets', 'stats'));
    }

    public function logout()
    {
        session()->forget('is_admin');
        return redirect()->route('home');
    }
}
