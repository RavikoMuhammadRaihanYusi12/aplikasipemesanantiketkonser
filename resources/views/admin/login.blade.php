@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md glass p-10 rounded-[2.5rem] shadow-2xl" data-aos="zoom-in">
        <div class="text-center mb-8">
            <h1 class="font-band text-3xl font-bold text-glow mb-2 uppercase tracking-tighter">Admin Portal</h1>
            <p class="text-xs text-slate-400 uppercase tracking-[0.3em]">Peterpan Concert 2026</p>
        </div>

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Email Address</label>
                <input type="email" name="email" id="email" required 
                    class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-4 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500/50 transition-all">
                @error('email')
                    <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Password</label>
                <input type="password" name="password" id="password" required 
                    class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-4 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500/50 transition-all">
            </div>

            <button type="submit" 
                class="w-full bg-cyan-600 hover:bg-cyan-500 text-white font-bold py-5 rounded-2xl shadow-xl transition-all transform hover:-translate-y-1 active:scale-95 uppercase tracking-[0.2em] font-band text-sm">
                Login Dashboard
            </button>
        </form>

        <div class="mt-8 text-center">
            <a href="{{ route('home') }}" class="text-xs text-slate-500 hover:text-white transition-colors uppercase tracking-widest font-bold">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
