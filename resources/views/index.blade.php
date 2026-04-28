@extends('layouts.app')

@section('content')
<div class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden">
    <!-- Hero Background -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/hero.png') }}" alt="Peterpan Hero" class="w-full h-full object-cover opacity-60">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-slate-900/50 to-slate-950"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 container mx-auto px-6 py-12 flex flex-col items-center">
        <div class="text-center mb-12" data-aos="fade-down">
            <h1 class="font-band text-5xl md:text-7xl font-bold tracking-tighter text-glow mb-4">PETERPAN</h1>
            <p class="text-xl md:text-2xl font-light tracking-widest text-cyan-400 uppercase">Live at GBK Stadium, Jakarta</p>
            <div class="mt-6 flex items-center justify-center space-x-4 text-slate-400">
                <span class="px-4 py-1 border border-slate-700 rounded-full text-sm">20 MEI 2026</span>
                <span class="px-4 py-1 border border-slate-700 rounded-full text-sm">STADION GBK</span>
            </div>
        </div>

        <div class="w-full max-w-md glass p-8 rounded-3xl" data-aos="zoom-in" data-aos-delay="200">
            <h2 class="text-2xl font-bold mb-6 text-center text-white">Pesan Tiket Sekarang</h2>
            <form action="{{ route('ticket.book') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" id="name" required 
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500/50 transition-all"
                        placeholder="Masukkan nama sesuai KTP">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-3">Jenis Tiket</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="ticket_type" value="VIP" class="peer sr-only" required>
                            <div class="p-4 rounded-xl border border-slate-700 bg-slate-900/30 peer-checked:border-cyan-500 peer-checked:bg-cyan-500/10 transition-all hover:bg-slate-800/50">
                                <p class="text-sm font-bold text-white uppercase">Sahabat Peterpan</p>
                                <p class="text-xs text-cyan-400 font-bold mt-1">IDR 100K</p>
                                <p class="text-[10px] text-slate-500 mt-1 uppercase tracking-tighter">VIP Access</p>
                            </div>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="ticket_type" value="Standard" class="peer sr-only">
                            <div class="p-4 rounded-xl border border-slate-700 bg-slate-900/30 peer-checked:border-cyan-500 peer-checked:bg-cyan-500/10 transition-all hover:bg-slate-800/50">
                                <p class="text-sm font-bold text-white uppercase">Teman Peterpan</p>
                                <p class="text-xs text-cyan-400 font-bold mt-1">IDR 50K</p>
                                <p class="text-[10px] text-slate-500 mt-1 uppercase tracking-tighter">Standard Access</p>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" 
                    class="w-full bg-cyan-600 hover:bg-cyan-500 text-white font-bold py-4 rounded-xl shadow-lg shadow-cyan-900/20 transition-all transform hover:-translate-y-1 active:scale-95 uppercase tracking-widest font-band text-sm">
                    Konfirmasi Pesanan
                </button>
            </form>
        </div>

        <!-- Footer Info -->
        <div class="mt-16 text-slate-500 text-xs text-center leading-relaxed max-w-lg" data-aos="fade-up" data-aos-delay="400">
            <p>&copy; 2026 Peterpan Band Legendaris Indonesia. All Rights Reserved.</p>
            <p class="mt-2 italic">"Tak ada yang abadi, namun musik akan selalu menemani."</p>
            <div class="mt-8">
                <a href="{{ route('admin.login') }}" class="text-[10px] font-bold text-slate-700 hover:text-cyan-500 transition-colors uppercase tracking-[0.4em]">Login Admin</a>
            </div>
        </div>
    </div>
</div>
@endsection
