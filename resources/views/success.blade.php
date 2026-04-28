@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-lg" data-aos="zoom-in">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-cyan-500/20 rounded-full mb-4">
                <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-white uppercase font-band tracking-widest">Pembayaran Berhasil</h2>
            <p class="text-slate-400 mt-2">Tiket konser Anda telah diterbitkan.</p>
        </div>

        <!-- Ticket Card -->
        <div class="bg-white text-slate-900 rounded-[2rem] overflow-hidden shadow-2xl relative">
            <!-- Ticket Top -->
            <div class="p-8 pb-4 border-b-2 border-dashed border-slate-200 relative">
                <!-- Decorative Circles -->
                <div class="absolute -left-4 -bottom-4 w-8 h-8 bg-[#020617] rounded-full"></div>
                <div class="absolute -right-4 -bottom-4 w-8 h-8 bg-[#020617] rounded-full"></div>
                
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">E-Ticket Konser</p>
                        <h3 class="text-3xl font-bold font-band tracking-tighter">PETERPAN</h3>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Ticket ID</p>
                        <p class="text-sm font-bold">{{ $ticket->order_id }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Nama Pembeli</p>
                        <p class="font-bold text-lg truncate">{{ $ticket->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Jenis Tiket</p>
                        <p class="font-bold text-lg text-cyan-600 uppercase">{{ $ticket->ticket_type === 'VIP' ? 'Sahabat Peterpan' : 'Teman Peterpan' }}</p>
                    </div>
                </div>
            </div>

            <!-- Ticket Bottom -->
            <div class="p-8 pt-6 bg-slate-50 flex flex-col items-center">
                <div class="bg-white p-4 rounded-2xl shadow-sm mb-6 border border-slate-100">
                    {!! QrCode::size(150)->generate(route('ticket.verify', $ticket->qr_code_token)) !!}
                </div>
                <div class="text-center">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Lokasi & Waktu</p>
                    <p class="text-sm font-bold">Stadion GBK, Jakarta</p>
                    <p class="text-xs text-slate-500">20 MEI 2026 | 19:00 WIB</p>
                </div>
                <div class="mt-8 pt-6 border-t border-slate-200 w-full text-center">
                    <p class="text-[9px] text-slate-400 uppercase italic">"Simpan tiket ini untuk verifikasi saat masuk ke venue"</p>
                </div>
            </div>
        </div>

        <div class="mt-8 flex flex-col space-y-4">
            <button onclick="window.print()" 
                class="w-full bg-slate-800 hover:bg-slate-700 text-white font-bold py-4 rounded-xl transition-all flex items-center justify-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                <span>Download / Cetak Tiket</span>
            </button>
            <a href="{{ route('home') }}" class="text-center text-sm text-slate-400 hover:text-cyan-400 transition-colors uppercase tracking-widest font-bold">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
