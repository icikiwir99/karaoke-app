@extends('layouts.app')

@section('title', 'Katalog Tipe Kamar Karaoke - HY KAROKE AND LOUNGE')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb & Header -->
    <div class="mb-10 text-center max-w-3xl mx-auto">
        <span class="text-xs font-bold uppercase tracking-wider text-purple-400">PILIHAN TIPE RUANGAN</span>
        <h1 class="text-3xl sm:text-5xl font-black text-white mt-1">Katalog Kamar Karaoke &amp; Lounge</h1>
        <p class="text-sm text-slate-400 mt-3 leading-relaxed">
            Seluruh kamar kami dirancang dengan akustik kedap suara berkualitas studio, pencahayaan LED ambiens dinamis, serta sound system profesional dari JBL, Bose, dan Meyer Sound.
        </p>
    </div>

    <!-- Tier Filter Tabs & Rooms List -->
    <div class="space-y-16">
        @php
            $tierLabels = [
                'small' => ['title' => 'Small Room (Kapasitas 2-4 Orang)', 'desc' => 'Pilihan tepat untuk hangout santai berdua atau bersama beberapa teman terdekat.', 'badge' => 'POPULER'],
                'medium' => ['title' => 'Medium Room (Kapasitas 6-8 Orang)', 'desc' => 'Ruangan favorit untuk pesta keluarga kecil, reuni akrab, atau arisan seru.', 'badge' => 'BEST SELLER'],
                'large' => ['title' => 'Large Room (Kapasitas 12-16 Orang)', 'desc' => 'Kamar luas dengan panggung mini dan efek lighting konser untuk grup besar.', 'badge' => 'PARTY SIZE'],
                'vip' => ['title' => 'Imperial VIP Suite (Kapasitas 20-25 Orang)', 'desc' => 'Suite privat termewah dengan private bar, toilet dalam eksklusif, dan pelayan pribadi.', 'badge' => 'ULTRA LUXURY'],
            ];
        @endphp

        @foreach(['small', 'medium', 'large', 'vip'] as $typeKey)
            @if(isset($rooms[$typeKey]))
                <div class="border-t border-slate-800/80 pt-10">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6">
                        <div>
                            <div class="flex items-center space-x-3">
                                <h2 class="text-2xl font-bold text-white">{{ $tierLabels[$typeKey]['title'] }}</h2>
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-purple-500/20 text-purple-300 border border-purple-500/30">
                                    {{ $tierLabels[$typeKey]['badge'] }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-400 mt-1">{{ $tierLabels[$typeKey]['desc'] }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($rooms[$typeKey] as $room)
                            <div class="bg-[#0c1222] border border-slate-800 rounded-2xl overflow-hidden hover:border-purple-500/50 transition-all flex flex-col justify-between group shadow-xl">
                                <div>
                                    <!-- Image / Visual Banner -->
                                    <div class="p-4 pb-0">
                                        <div class="aspect-video w-full overflow-hidden rounded-xl bg-gradient-to-tr from-slate-900 via-slate-800 to-purple-950 relative flex items-center justify-center">
                                            @if($room->image_url)
                                                <img src="{{ $room->image_url }}" alt="{{ $room->name ?? $room->room_number }}" loading="lazy"
                                                    class="object-cover w-full h-full"
                                                    onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                                <div class="hidden w-full h-full flex flex-col items-center justify-center p-4">
                                                    <div class="w-12 h-12 rounded-2xl bg-purple-600/20 border border-purple-500/30 flex items-center justify-center text-purple-400 mb-1.5">
                                                        <i class="fa-solid fa-door-open text-xl"></i>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="w-full h-full flex flex-col items-center justify-center p-4">
                                                    <div class="w-12 h-12 rounded-2xl bg-purple-600/20 border border-purple-500/30 flex items-center justify-center text-purple-400 mb-1.5 group-hover:scale-110 transition-transform">
                                                        <i class="fa-solid fa-door-open text-xl"></i>
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="z-10 absolute bottom-2.5 left-2.5 bg-slate-950/80 backdrop-blur-sm px-2.5 py-1 rounded-lg border border-slate-700/70">
                                                <span class="text-sm font-black text-white font-mono tracking-wider">{{ $room->room_number }}</span>
                                                <span class="text-[11px] text-purple-300 font-semibold ml-1.5">{{ $room->name }}</span>
                                            </div>

                                            <!-- Status Badge -->
                                            <div class="z-10 absolute top-2.5 right-2.5">
                                                @if($room->status === 'available')
                                                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-emerald-500/90 text-slate-950">
                                                        Ready
                                                    </span>
                                                @elseif($room->status === 'occupied')
                                                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-rose-500/90 text-white">
                                                        Digunakan
                                                    </span>
                                                @elseif($room->status === 'cleaning')
                                                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-cyan-500/90 text-slate-950">
                                                        Cleaning
                                                    </span>
                                                @else
                                                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-700/90 text-slate-200">
                                                        Maintenance
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Content -->
                                    <div class="p-6">
                                        <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                                            <div>
                                                <span class="text-[10px] uppercase font-bold text-slate-500">Tarif Sewa</span>
                                                <p class="text-xl font-extrabold text-amber-400 font-mono">{{ $room->formatted_price }} <span class="text-xs text-slate-400 font-sans font-normal">/ Jam</span></p>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-[10px] uppercase font-bold text-slate-500">Kapasitas</span>
                                                <p class="text-sm font-bold text-slate-200"><i class="fa-solid fa-users text-purple-400 mr-1"></i> Max {{ $room->capacity }} Org</p>
                                            </div>
                                        </div>

                                        <p class="text-xs text-slate-400 mt-4 leading-relaxed line-clamp-2">{{ $room->description }}</p>

                                        <!-- Facilities Tags -->
                                        <div class="mt-4">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block mb-2">Fasilitas Utama:</span>
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach($room->facilities_array as $fac)
                                                    <span class="bg-slate-800/80 text-slate-300 text-[10px] px-2 py-0.5 rounded border border-slate-700/60">
                                                        {{ $fac }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Button -->
                                <div class="p-6 pt-0">
                                    <a href="{{ route('customer.reservation') }}?room_id={{ $room->id }}"
                                        class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-bold text-xs text-center block transition-all shadow-lg shadow-purple-600/20">
                                        Pilih Kamar {{ $room->room_number }} &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>
@endsection
