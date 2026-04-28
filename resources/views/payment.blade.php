@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-lg glass p-8 rounded-3xl" data-aos="fade-up">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-white">Pembayaran</h2>
                <p class="text-sm text-slate-400">Order ID: <span class="text-cyan-400">{{ $order_id }}</span></p>
            </div>
            <div class="text-right">
                <p class="text-xs text-slate-400 uppercase tracking-widest">Total Bayar</p>
                <p class="text-xl font-bold text-cyan-400">IDR {{ number_format($booking_data['price'], 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl flex flex-col items-center">
            <img src="{{ asset('images/qris.png') }}" alt="QRIS" class="w-full max-w-[250px] mb-4">
            <div class="text-center">
                <p class="text-slate-800 font-bold text-sm uppercase">QRIS Statis - Peterpan Concert</p>
                <p class="text-slate-500 text-[10px] mt-1">Silakan scan QR di atas menggunakan aplikasi e-wallet Anda (GOPAY, OVO, DANA, dll)</p>
            </div>
        </div>

        <div class="mt-8 space-y-4">
            <div class="p-4 rounded-xl bg-slate-900/50 border border-slate-700">
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-slate-400">Nama Pembeli</span>
                    <span class="text-white font-medium">{{ $booking_data['name'] }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-400">Kategori Tiket</span>
                    <span class="text-cyan-400 font-bold uppercase">{{ $booking_data['ticket_type'] === 'VIP' ? 'Sahabat Peterpan' : 'Teman Peterpan' }}</span>
                </div>
            </div>

            <form action="{{ route('ticket.payment.process', $order_id) }}" method="POST">
                @csrf
                <button type="submit" 
                    class="w-full bg-cyan-600 hover:bg-cyan-500 text-white font-bold py-4 rounded-xl shadow-lg transition-all transform hover:-translate-y-1 active:scale-95 uppercase tracking-widest font-band text-sm">
                    Konfirmasi Sudah Bayar
                </button>
            </form>
            
            <a href="{{ route('home') }}" class="block text-center text-sm text-slate-500 hover:text-white transition-colors">
                Batalkan Pesanan
            </a>
        </div>
    </div>
</div>
@endsection
