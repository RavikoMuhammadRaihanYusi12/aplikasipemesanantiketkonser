@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#020617] p-4 md:p-10">
    <div class="container mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-6" data-aos="fade-down">
            <div>
                <h1 class="font-band text-3xl md:text-4xl font-bold text-glow uppercase tracking-tighter">Admin Dashboard</h1>
                <p class="text-xs text-slate-400 mt-1 uppercase tracking-[0.4em]">Monitoring Tiket Konser Peterpan 2026</p>
            </div>
            <div class="flex items-center space-x-4">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="glass px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-white transition-all">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12" data-aos="fade-up" data-aos-delay="100">
            <div class="glass p-8 rounded-3xl border-slate-800">
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Total Tiket Terjual</p>
                <p class="text-4xl font-black text-white">{{ $stats['total_tickets'] }}</p>
            </div>
            <div class="glass p-8 rounded-3xl border-cyan-900/30">
                <p class="text-[10px] font-black text-cyan-500 uppercase tracking-widest mb-2">Total Pendapatan</p>
                <p class="text-4xl font-black text-cyan-400">IDR {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
            </div>
            <div class="glass p-8 rounded-3xl border-slate-800">
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Sahabat Peterpan (VIP)</p>
                <p class="text-4xl font-black text-white">{{ $stats['vip_count'] }}</p>
            </div>
            <div class="glass p-8 rounded-3xl border-slate-800">
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Teman Peterpan (Standard)</p>
                <p class="text-4xl font-black text-white">{{ $stats['standard_count'] }}</p>
            </div>
        </div>

        <!-- Table Section -->
        <div class="glass rounded-[2rem] overflow-hidden border-slate-800" data-aos="fade-up" data-aos-delay="200">
            <div class="p-8 border-b border-slate-800 flex justify-between items-center">
                <h2 class="text-xl font-bold text-white tracking-tight">Daftar Orderan Tiket</h2>
                <span class="px-4 py-1 bg-cyan-500/10 text-cyan-400 text-[10px] font-bold rounded-full uppercase tracking-widest border border-cyan-500/20">Live Update</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900/50 text-[10px] font-black text-slate-500 uppercase tracking-widest">
                            <th class="px-8 py-5">Order ID</th>
                            <th class="px-8 py-5">Nama Pembeli</th>
                            <th class="px-8 py-5">Kategori</th>
                            <th class="px-8 py-5">Harga</th>
                            <th class="px-8 py-5">Status</th>
                            <th class="px-8 py-5">Waktu Order</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($tickets as $ticket)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="px-8 py-6 font-bold text-cyan-400 text-sm tracking-tighter">{{ $ticket->order_id }}</td>
                                <td class="px-8 py-6 text-slate-300 font-medium">{{ $ticket->name }}</td>
                                <td class="px-8 py-6">
                                    <span class="text-[10px] font-black uppercase tracking-widest {{ $ticket->ticket_type === 'VIP' ? 'text-purple-400' : 'text-orange-400' }}">
                                        {{ $ticket->ticket_type === 'VIP' ? 'Sahabat Peterpan' : 'Teman Peterpan' }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-slate-400 text-sm">IDR {{ number_format($ticket->price, 0, ',', '.') }}</td>
                                <td class="px-8 py-6">
                                    @if($ticket->status === 'valid')
                                        <span class="px-3 py-1 bg-green-500/10 text-green-400 text-[9px] font-black rounded-full uppercase tracking-widest border border-green-500/20">Belum Digunakan</span>
                                    @else
                                        <span class="px-3 py-1 bg-slate-700/50 text-slate-500 text-[9px] font-black rounded-full uppercase tracking-widest border border-slate-700">Sudah Terpakai</span>
                                    @endif
                                </td>
                                <td class="px-8 py-6 text-slate-500 text-xs">{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-8 py-20 text-center text-slate-600 italic">
                                    Belum ada orderan tiket yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-12 text-center text-slate-600 text-[10px] font-bold uppercase tracking-[0.3em]">
            &copy; 2026 Admin Portal Peterpan - Confidential Data
        </div>
    </div>
</div>
@endsection
