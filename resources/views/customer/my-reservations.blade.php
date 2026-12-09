@extends('layouts.app')

@section('title', 'Reservasi Saya - HY KAROKE AND LOUNGE')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-purple-400">RIWAYAT BOOKING PELANGGAN</span>
            <h1 class="text-3xl font-black text-white mt-1">Reservasi Saya</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1">
                Pantau status konfirmasi kasir dan detail pemesanan kamar karaoke Anda.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <button type="button" onclick="window.location.reload()"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold border border-slate-700 transition-all">
                <i class="fa-solid fa-rotate-right mr-1.5 text-amber-400"></i> Refresh Status
            </button>
            <a href="{{ route('customer.reservation') }}"
                class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white text-xs font-black shadow-lg shadow-purple-600/25 transition-all">
                <i class="fa-solid fa-plus mr-2"></i> Buat Reservasi Baru
            </a>
        </div>
    </div>

    @if($bookings->isEmpty())
        <div class="bg-[#0c1222] border border-slate-800 rounded-3xl p-12 text-center shadow-xl">
            <div class="w-16 h-16 rounded-2xl bg-purple-600/20 border border-purple-500/30 text-purple-400 flex items-center justify-center mx-auto text-2xl mb-4">
                <i class="fa-solid fa-calendar-xmark"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Belum Ada Riwayat Reservasi</h3>
            <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                Anda belum pernah membuat reservasi kamar karaoke. Mulai pesan kamar impian Anda sekarang!
            </p>
            <a href="{{ route('customer.reservation') }}"
                class="inline-flex items-center mt-5 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs transition-all">
                <i class="fa-solid fa-calendar-check mr-2"></i> Pesan Kamar Sekarang
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($bookings as $booking)
                @php
                    $statusBadge = $booking->status_badge;
                @endphp
                <div class="bg-[#0c1222] border border-slate-800 hover:border-purple-500/40 rounded-2xl p-6 shadow-xl transition-all">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-800">
                        <div>
                            <span class="text-[10px] uppercase font-bold tracking-wider text-slate-500">Kode Booking</span>
                            <p class="text-lg font-mono font-black text-amber-400">{{ $booking->booking_code }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-lg text-[11px] font-extrabold uppercase border {{ $statusBadge['class'] }}">
                                {{ $statusBadge['label'] }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 py-4 text-xs">
                        <div>
                            <span class="text-slate-500 block text-[10px] uppercase font-bold">Kamar Karaoke</span>
                            <span class="font-bold text-white mt-0.5 block">
                                {{ $booking->room ? $booking->room->room_number . ' - ' . $booking->room->name : '-' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-[10px] uppercase font-bold">Paket Bundling</span>
                            <span class="font-semibold text-purple-300 mt-0.5 block">
                                {{ $booking->package ? $booking->package->name : 'Reguler (Tanpa Paket)' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-[10px] uppercase font-bold">Tanggal &amp; Jam</span>
                            <span class="font-bold text-white mt-0.5 block">
                                {{ $booking->start_time->format('d M Y, H:i') }} WIB ({{ $booking->duration_hours }} Jam)
                            </span>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-[10px] uppercase font-bold">Total Estimasi</span>
                            <span class="text-base font-black text-amber-400 font-mono mt-0.5 block">
                                {{ $booking->formatted_total }}
                            </span>
                        </div>
                    </div>

                    @if($booking->items->count() > 0 || ($booking->include_lc && $booking->lc_qty > 0))
                        <div class="pt-3 border-t border-slate-800/70 flex flex-wrap gap-3 text-[11px] text-slate-400">
                            @if($booking->include_lc && $booking->lc_qty > 0)
                                <span class="px-2.5 py-1 rounded-lg bg-pink-500/10 border border-pink-500/20 text-pink-300">
                                    <i class="fa-solid fa-person-dress mr-1"></i> LC: {{ $booking->lc_qty }} Org &times; {{ $booking->lc_hours }} Jam
                                </span>
                            @endif
                            @if($booking->items->count() > 0)
                                <span class="px-2.5 py-1 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-300">
                                    <i class="fa-solid fa-wine-glass mr-1"></i> Pre-Order: {{ $booking->items->sum('quantity') }} Item
                                </span>
                            @endif
                        </div>
                    @endif

                    <div class="pt-4 mt-3 border-t border-slate-800/70 flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[11px] text-slate-500">Dibuat pada {{ $booking->created_at->format('d M Y H:i') }}</span>
                        <a href="{{ route('customer.reservation.success', $booking->id) }}"
                            class="inline-flex items-center px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-emerald-600 text-emerald-300 hover:text-white text-xs font-bold transition-all border border-slate-700 hover:border-emerald-500">
                            <i class="fa-brands fa-whatsapp mr-1.5 text-sm"></i> Detail &amp; Konfirmasi WhatsApp
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@if($bookings->contains('status', 'pending'))
<script>
    setTimeout(function() {
        window.location.reload();
    }, 12000);
</script>
@endif
@endsection
