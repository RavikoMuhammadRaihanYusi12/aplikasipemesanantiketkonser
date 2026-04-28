@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-lg text-center" data-aos="fade-up">
        @if($status === 'success')
            <div class="inline-flex items-center justify-center w-24 h-24 bg-green-500/20 rounded-full mb-8" data-aos="zoom-in" data-aos-delay="200">
                <svg class="w-12 h-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-white mb-4 font-band tracking-tighter">VERIFIKASI BERHASIL!</h1>
            <p class="text-xl text-cyan-400 font-bold mb-8 uppercase tracking-widest">{{ $message }}</p>

            <div class="glass p-8 rounded-3xl mb-8 border-green-500/30">
                <p class="text-slate-400 text-sm uppercase tracking-widest mb-2">Selamat Datang</p>
                <h2 class="text-3xl font-bold text-white mb-1">{{ $ticket->name }}</h2>
                <p class="text-cyan-400 font-bold">#{{ $ticket->order_id }}</p>
                <div class="mt-6 pt-6 border-t border-slate-700">
                    <p class="text-slate-300 italic">"Terima kasih telah menjadi bagian dari sejarah. Suaramu di GBK akan menjadi melodi yang tak terlupakan. Nikmati setiap detik bersama Peterpan!"</p>
                </div>
            </div>
        @elseif($status === 'used')
            <div class="inline-flex items-center justify-center w-24 h-24 bg-yellow-500/20 rounded-full mb-8" data-aos="zoom-in" data-aos-delay="200">
                <svg class="w-12 h-12 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-white mb-4 font-band tracking-tighter">TIKET SUDAH TERPAKAI</h1>
            <p class="text-lg text-yellow-400 font-bold mb-8">{{ $message }}</p>

            <div class="glass p-8 rounded-3xl mb-8 border-yellow-500/30 opacity-60">
                <p class="text-slate-400 text-sm uppercase tracking-widest mb-2">Data Pemegang Tiket</p>
                <h2 class="text-2xl font-bold text-white mb-1">{{ $ticket->name }}</h2>
                <p class="text-slate-400">ID: {{ $ticket->order_id }}</p>
                <p class="text-xs text-slate-500 mt-4 uppercase italic">"Satu tiket, satu kenangan. QR Code ini sudah tidak berlaku lagi."</p>
            </div>
        @else
            <div class="inline-flex items-center justify-center w-24 h-24 bg-red-500/20 rounded-full mb-8" data-aos="zoom-in" data-aos-delay="200">
                <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-white mb-4 font-band tracking-tighter">INVALID</h1>
            <p class="text-xl text-red-400 font-bold mb-8 uppercase tracking-widest">{{ $message }}</p>
        @endif

        <a href="{{ route('home') }}" class="inline-block bg-slate-800 hover:bg-slate-700 text-white font-bold py-4 px-8 rounded-xl transition-all uppercase tracking-widest text-sm">
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
