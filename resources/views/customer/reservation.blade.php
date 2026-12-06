@extends('layouts.app')

@section('title', 'Form Reservasi Online - HY KAROKE AND LOUNGE')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <div class="text-center max-w-2xl mx-auto mb-10">
        <span class="text-xs font-bold uppercase tracking-wider text-purple-400">BOOKING ONLINE CEPAT & MUDAH</span>
        <h1 class="text-3xl sm:text-4xl font-black text-white mt-1">Formulir Reservasi Kamar Karaoke</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-2">
            Pesan kamar impian Anda, tentukan add-on pemandu lagu (LC), dan pre-order minuman sebelum tiba di lokasi.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-8 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs">
            <h4 class="font-bold mb-1">Perhatian! Mohon lengkapi formulir dengan benar:</h4>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('customer.reservation.store') }}" id="reservation-form">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left & Center: Form Steps (2 Columns) -->
            <div class="lg:col-span-2 space-y-8">
                <!-- STEP 1: Data Pemesan -->
                <div class="bg-[#0c1222] border border-slate-800 rounded-2xl p-6 shadow-xl">
                    <h3 class="text-base font-bold text-white flex items-center mb-4">
                        <span class="w-7 h-7 rounded-lg bg-purple-600/30 border border-purple-500/40 text-purple-400 flex items-center justify-center text-xs font-black mr-2.5">1</span>
                        Informasi Kontak Tamu
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Nama Lengkap Pemesan *</label>
                            <input type="text" name="customer_name" required value="{{ old('customer_name', auth()->user() ? auth()->user()->name : '') }}"
                                placeholder="Contoh: Hendra Kusuma"
                                class="w-full px-4 py-2.5 bg-slate-900 border border-slate-700/80 rounded-xl text-sm text-white focus:outline-none focus:border-purple-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">No. WhatsApp Aktif *</label>
                            <input type="text" name="customer_phone" required value="{{ old('customer_phone', auth()->user() ? auth()->user()->phone : '') }}"
                                placeholder="Contoh: 081234567890"
                                class="w-full px-4 py-2.5 bg-slate-900 border border-slate-700/80 rounded-xl text-sm text-white focus:outline-none focus:border-purple-500">
                            <span class="text-[10px] text-slate-500 mt-1 block">Konfirmasi dan link WhatsApp otomatis akan dikirim ke nomor ini.</span>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: Pilih Kamar & Waktu -->
                <div class="bg-[#0c1222] border border-slate-800 rounded-2xl p-6 shadow-xl">
                    <h3 class="text-base font-bold text-white flex items-center mb-4">
                        <span class="w-7 h-7 rounded-lg bg-purple-600/30 border border-purple-500/40 text-purple-400 flex items-center justify-center text-xs font-black mr-2.5">2</span>
                        Pilih Kamar & Jadwal
                    </h3>

                    <!-- Optional Bundling Package Selector -->
                    <div class="mb-5">
                        <label class="block text-xs font-semibold text-amber-400 uppercase tracking-wider mb-1.5">
                            <i class="fa-solid fa-gift mr-1"></i> Pilihan Paket Bundling (Opsional)
                        </label>
                        <select name="package_id" id="package-selector"
                            class="w-full px-4 py-2.5 bg-slate-900 border border-amber-500/40 rounded-xl text-sm text-amber-200 focus:outline-none focus:border-amber-400">
                            <option value="" data-price="0" data-room-type="">-- Tanpa Paket (Sewa Kamar Reguler) --</option>
                            @foreach($packages as $pkg)
                                <option value="{{ $pkg->id }}" data-price="{{ $pkg->price }}" data-room-type="{{ $pkg->room_type }}" {{ (string) old('package_id', $selectedPackageId) === (string) $pkg->id ? 'selected' : '' }}>
                                    {{ $pkg->name }} - {{ $pkg->formatted_price }} (Termasuk Room {{ strtoupper($pkg->room_type) }} {{ $pkg->room_hours }} Jam {{ $pkg->include_lc_qty > 0 ? '+ ' . $pkg->include_lc_qty . ' LC' : '' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Room Selection -->
                    <div class="mb-5">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Pilih Kamar Karaoke *</label>
                        <select name="room_id" id="room-selector" required
                            class="w-full px-4 py-2.5 bg-slate-900 border border-slate-700/80 rounded-xl text-sm text-white focus:outline-none focus:border-purple-500">
                            <option value="" data-price="0" data-image="">-- Pilih Ruangan Kamar --</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}" data-price="{{ $room->price_per_hour }}" data-type="{{ $room->type }}" data-image="{{ $room->image_url ?? '' }}" {{ (string) old('room_id', $selectedRoomId) === (string) $room->id ? 'selected' : '' }}>
                                    {{ $room->room_number }} - {{ $room->name }} ({{ ucfirst($room->type) }}, Max {{ $room->capacity }} Org) - {{ $room->formatted_price }}/Jam
                                </option>
                            @endforeach
                        </select>
                        <div id="room-preview-box" class="mt-3 aspect-video w-full overflow-hidden rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center">
                            <img id="room-preview-img" src="" alt="Preview Kamar" class="hidden object-cover w-full h-full">
                            <div id="room-preview-placeholder" class="w-full h-full flex flex-col items-center justify-center text-slate-400 p-4 text-center">
                                <i class="fa-solid fa-door-open text-2xl text-purple-400 mb-2"></i>
                                <span id="room-preview-placeholder-text" class="text-xs">Pilih kamar karaoke di atas untuk melihat tampilan ruangan</span>
                            </div>
                        </div>
                    </div>

                    <!-- Date, Time & Duration -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Tanggal Booking *</label>
                            <input type="date" name="start_date" id="start_date" required min="{{ date('Y-m-d') }}" value="{{ old('start_date', date('Y-m-d')) }}"
                                class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700/80 rounded-xl text-sm text-white focus:outline-none focus:border-purple-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Jam Mulai *</label>
                            <select name="start_hour" id="start_hour" required
                                class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700/80 rounded-xl text-sm text-white focus:outline-none focus:border-purple-500">
                                @for($h = 13; $h <= 27; $h++)
                                    @php
                                        $displayH = $h >= 24 ? $h - 24 : $h;
                                        $timeStr = sprintf('%02d:00', $displayH);
                                        $timeStrHalf = sprintf('%02d:30', $displayH);
                                        $selectedHour = old('start_hour', '19:00');
                                    @endphp
                                    <option value="{{ $timeStr }}" {{ $timeStr === $selectedHour ? 'selected' : '' }}>{{ $timeStr }} WIB</option>
                                    <option value="{{ $timeStrHalf }}" {{ $timeStrHalf === $selectedHour ? 'selected' : '' }}>{{ $timeStrHalf }} WIB</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Durasi Sewa (Jam) *</label>
                            {{-- FIX: select diganti input angka dengan tombol +/- (data-stepper) --}}
                            <input type="number" data-stepper name="duration_hours" id="duration-selector" required min="1" max="6" step="1" value="{{ old('duration_hours', 2) }}"
                                class="px-3.5 py-2.5 bg-slate-900 text-sm text-white font-mono">
                        </div>
                    </div>
                </div>

                <!-- STEP 3: Add-on Pemandu Lagu (LC) -->
                <div class="bg-[#0c1222] border border-slate-800 rounded-2xl p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-bold text-white flex items-center">
                            <span class="w-7 h-7 rounded-lg bg-pink-600/30 border border-pink-500/40 text-pink-400 flex items-center justify-center text-xs font-black mr-2.5">3</span>
                            Opsi Add-on Pemandu Lagu (LC)
                        </h3>

                        {{-- Toggle Gunakan LC: abu saat OFF, pink menyala + knob memantul saat ON --}}
                        <label for="include-lc-toggle" class="relative inline-flex items-center cursor-pointer select-none">
                            <input type="checkbox" name="include_lc" id="include-lc-toggle" value="1" class="peer sr-only" {{ old('include_lc') ? 'checked' : '' }}>

                            <span class="w-12 h-7 rounded-full bg-slate-700 border border-slate-600 transition-all duration-500
                                         peer-checked:bg-pink-600 peer-checked:border-pink-400
                                         peer-checked:shadow-[0_0_16px_rgba(236,72,153,0.7)]
                                         peer-focus-visible:ring-2 peer-focus-visible:ring-pink-400"></span>

                            <span class="absolute left-[4px] top-1/2 -mt-[10px] w-5 h-5 rounded-full bg-slate-400 shadow
                                         transition-all duration-500 ease-[cubic-bezier(0.34,1.56,0.64,1)]
                                         peer-checked:translate-x-5 peer-checked:bg-white
                                         peer-checked:shadow-[0_0_12px_rgba(255,255,255,0.9)]"></span>

                            <span class="ml-2.5 text-xs font-bold text-slate-400 transition-colors duration-300 peer-checked:text-pink-300">Gunakan LC</span>
                        </label>
                    </div>

                    <div id="lc-options-container" class="hidden space-y-4 pt-4 border-t border-slate-800">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Jumlah Pemandu Lagu (Orang)</label>
                                {{-- FIX: select diganti stepper +/-. Otomatis mengikuti jumlah personel yang dicentang --}}
                                <input type="number" data-stepper name="lc_qty" id="lc-qty" min="1" max="4" step="1" value="{{ old('lc_qty', 1) }}"
                                    class="px-3.5 py-2.5 bg-slate-900 text-sm text-white font-mono">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Durasi Pemandu Lagu (Jam)</label>
                                {{-- FIX: stepper +/-. Maksimal otomatis = durasi sewa kamar --}}
                                <input type="number" data-stepper name="lc_hours" id="lc-hours" min="1" max="4" step="1" value="{{ old('lc_hours', 2) }}"
                                    class="px-3.5 py-2.5 bg-slate-900 text-sm text-white font-mono">
                            </div>
                        </div>

                        <div>
                            <span class="text-xs font-semibold text-slate-300 uppercase tracking-wider block mb-2">Request Personel LC Favorit (Opsional):</span>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                @foreach($companions as $comp)
                                    <label class="p-2.5 rounded-xl border border-slate-800 bg-slate-900/60 hover:border-pink-500/40 cursor-pointer flex items-center space-x-2 text-xs">
                                        {{-- FIX: data-price ditambahkan agar tarif personel terbaca saat menghitung --}}
                                        <input type="checkbox" name="selected_companions[]" value="{{ $comp->id }}" data-price="{{ $comp->price_per_hour }}"
                                            {{ in_array($comp->id, old('selected_companions', [])) ? 'checked' : '' }}
                                            class="rounded bg-slate-800 border-slate-700 text-pink-600 focus:ring-0">
                                        <div>
                                            <span class="font-bold text-white block">{{ $comp->stage_name }}</span>
                                            <span class="text-[10px] text-pink-400 font-mono">Rp {{ number_format($comp->price_per_hour, 0, ',', '.') }}/Jam</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <p class="text-[10px] text-slate-500 mt-2">Biaya LC dihitung setelah Anda memilih personel.</p>
                        </div>
                    </div>
                </div>

                <!-- STEP 4: Pre-Order Minuman Khusus & F&B -->
                <div class="bg-[#0c1222] border border-slate-800 rounded-2xl p-6 shadow-xl">
                    <h3 class="text-base font-bold text-white flex items-center mb-2">
                        <span class="w-7 h-7 rounded-lg bg-amber-600/30 border border-amber-500/40 text-amber-400 flex items-center justify-center text-xs font-black mr-2.5">4</span>
                        Pre-Order Minuman / Miras & F&B (Opsional)
                    </h3>
                    <p class="text-xs text-slate-400 mb-4 leading-relaxed">
                        Pesan minuman dan snack di muka agar dapat disiapkan lebih awal dan siap santap begitu Anda tiba di room.
                    </p>

                    <div class="space-y-4 max-h-96 overflow-y-auto pr-2">
                        @if(isset($products['alcohol']))
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400 block mb-2">Minuman Khusus & Miras:</span>
                                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-3 gap-3">
                                    @foreach($products['alcohol'] as $prod)
                                        <div class="p-2.5 bg-slate-900/80 border border-slate-800 rounded-xl flex flex-col text-xs">
                                            <div class="aspect-square w-full bg-white rounded-xl overflow-hidden flex items-center justify-center p-3 mb-2.5">
                                                @if($prod->image_url)
                                                    <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" loading="lazy"
                                                        class="object-contain w-full h-full"
                                                        onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                                    <div class="hidden w-full h-full flex items-center justify-center text-slate-400 text-2xl">
                                                        <i class="fa-solid fa-martini-glass-citrus"></i>
                                                    </div>
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-2xl">
                                                        <i class="fa-solid fa-martini-glass-citrus"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-bold text-slate-200 leading-snug line-clamp-2 min-h-[2.25rem]">{{ $prod->name }}</p>
                                                <span class="text-[11px] text-amber-400 font-mono font-semibold mt-1 block">{{ $prod->formatted_price }}</span>
                                            </div>
                                            <div class="mt-auto pt-2.5 w-full flex items-center justify-between">
                                                {{-- FIX: data-stepper + max = sisa stok produk --}}
                                                <input type="number" data-stepper min="0" max="{{ $prod->stock }}" name="preorder_products[{{ $prod->id }}]" value="{{ old('preorder_products.' . $prod->id, 0) }}"
                                                    data-price="{{ $prod->selling_price }}"
                                                    class="preorder-input w-full px-2 py-1 bg-slate-950 border border-slate-700 rounded text-center text-xs text-white focus:outline-none focus:border-amber-400 font-mono">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if(isset($products['food']))
                            <div class="pt-2">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-purple-400 block mb-2">Makanan & Snack:</span>
                                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-3 gap-3">
                                    @foreach($products['food'] as $prod)
                                        <div class="p-2.5 bg-slate-900/80 border border-slate-800 rounded-xl flex flex-col text-xs">
                                            <div class="aspect-square w-full bg-white rounded-xl overflow-hidden flex items-center justify-center p-3 mb-2.5">
                                                @if($prod->image_url)
                                                    <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" loading="lazy"
                                                        class="object-contain w-full h-full"
                                                        onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                                    <div class="hidden w-full h-full flex items-center justify-center text-slate-400 text-2xl">
                                                        <i class="fa-solid fa-utensils"></i>
                                                    </div>
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-2xl">
                                                        <i class="fa-solid fa-utensils"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-bold text-slate-200 leading-snug line-clamp-2 min-h-[2.25rem]">{{ $prod->name }}</p>
                                                <span class="text-[11px] text-purple-400 font-mono font-semibold mt-1 block">{{ $prod->formatted_price }}</span>
                                            </div>
                                            <div class="mt-auto pt-2.5 w-full flex items-center justify-between">
                                                {{-- FIX: data-stepper + max = sisa stok produk --}}
                                                <input type="number" data-stepper min="0" max="{{ $prod->stock }}" name="preorder_products[{{ $prod->id }}]" value="{{ old('preorder_products.' . $prod->id, 0) }}"
                                                    data-price="{{ $prod->selling_price }}"
                                                    class="preorder-input w-full px-2 py-1 bg-slate-950 border border-slate-700 rounded text-center text-xs text-white focus:outline-none focus:border-purple-400 font-mono">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- STEP 5: Catatan Tambahan -->
                <div class="bg-[#0c1222] border border-slate-800 rounded-2xl p-6 shadow-xl">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Catatan Khusus / Request Tambahan</label>
                    <textarea name="notes" rows="2" placeholder="Contoh: Tolong siapkan gelas es ekstra dan 2 mic cadangan..."
                        class="w-full px-4 py-2.5 bg-slate-900 border border-slate-700/80 rounded-xl text-xs text-white focus:outline-none focus:border-purple-500">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Right Column: Sticky Summary & Checkout Card -->
            <div class="lg:col-span-1">
                <div class="sticky top-28 bg-[#0c1222] border border-purple-500/30 rounded-2xl p-6 shadow-2xl">
                    <h3 class="text-base font-bold text-white mb-4 pb-3 border-b border-slate-800 flex items-center justify-between">
                        <span>Ringkasan Estimasi</span>
                        <i class="fa-solid fa-receipt text-purple-400"></i>
                    </h3>

                    <div class="space-y-3 text-xs mb-6">
                        <div class="flex items-center justify-between text-slate-300">
                            <span>Sewa Kamar / Paket</span>
                            <span id="summary-room-cost" class="font-mono font-bold text-white">Rp 0</span>
                        </div>
                        <div>
                            <div class="flex items-center justify-between text-slate-300">
                                <span>Add-on Pemandu Lagu (LC)</span>
                                <span id="summary-lc-cost" class="font-mono font-bold text-pink-400">Rp 0</span>
                            </div>
                            {{-- FIX: rincian perhitungan LC --}}
                            <p id="summary-lc-detail" class="text-[10px] text-slate-500 mt-1 text-right"></p>
                        </div>
                        <div class="flex items-center justify-between text-slate-300">
                            <span>Pre-Order Minuman & F&B</span>
                            <span id="summary-fnb-cost" class="font-mono font-bold text-amber-400">Rp 0</span>
                        </div>

                        <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
                            <span class="text-sm font-extrabold text-white">Total Estimasi</span>
                            <span id="summary-grand-total" class="text-xl font-black text-amber-400 font-mono">Rp 0</span>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-purple-950/40 border border-purple-500/20 text-[11px] text-purple-300 mb-6 space-y-1">
                        <p class="font-bold flex items-center"><i class="fa-brands fa-whatsapp text-emerald-400 text-sm mr-1.5"></i> Integrasi Otomatis WhatsApp</p>
                        <p class="leading-relaxed">Setelah menekan tombol di bawah, rincian booking Anda akan terformat rapi dan siap dikirimkan ke kasir via WhatsApp!</p>
                    </div>

                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-black text-sm shadow-xl shadow-purple-600/30 transition-all hover:scale-[1.02] border border-purple-400/40">
                        <i class="fa-solid fa-paper-plane mr-2"></i> Kirim Reservasi Sekarang
                    </button>

                    @php
                        $cashierWa = preg_replace('/[^0-9]/', '', config('services.whatsapp.cashier_number', '6281274241875'));
                        $defaultWaMsg = "Halo Kasir HY Karaoke & Lounge,\nSaya ingin konfirmasi / menanyakan ketersediaan reservasi room karaoke.";
                    @endphp
                    <a id="wa-direct-btn"
                        href="https://wa.me/{{ $cashierWa }}?text={{ urlencode($defaultWaMsg) }}"
                        target="_blank" rel="noopener"
                        class="mt-3 w-full py-3 px-4 rounded-xl bg-emerald-600/20 hover:bg-emerald-600 text-emerald-300 hover:text-white font-bold text-xs flex items-center justify-center transition-all border border-emerald-500/40">
                        <i class="fa-brands fa-whatsapp text-base mr-2"></i> Konfirmasi / Hubungi Kasir via WhatsApp
                    </a>

                    <span class="block text-center text-[10px] text-slate-500 mt-3">Tidak dipungut biaya booking online. Pembayaran dilakukan di kasir saat tiba.</span>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const packageSelector = document.getElementById('package-selector');
        const roomSelector = document.getElementById('room-selector');
        const durationInput = document.getElementById('duration-selector');
        const lcToggle = document.getElementById('include-lc-toggle');
        const lcContainer = document.getElementById('lc-options-container');
        const lcQty = document.getElementById('lc-qty');
        const lcHours = document.getElementById('lc-hours');
        const companionBoxes = document.querySelectorAll('input[name="selected_companions[]"]');
        const preorderInputs = document.querySelectorAll('.preorder-input');

        const summaryRoom = document.getElementById('summary-room-cost');
        const summaryLc = document.getElementById('summary-lc-cost');
        const summaryLcDetail = document.getElementById('summary-lc-detail');
        const summaryFnb = document.getElementById('summary-fnb-cost');
        const summaryGrand = document.getElementById('summary-grand-total');

        function formatRp(val) {
            return 'Rp ' + Math.round(val).toLocaleString('id-ID');
        }

        function refreshStepper(el) {
            if (el && typeof el.refreshStepper === 'function') el.refreshStepper();
        }

        function checkedCompanions() {
            return Array.from(companionBoxes).filter(cb => cb.checked);
        }

        // FIX: sinkronkan input LC dengan durasi sewa & personel yang dipilih
        function syncLcInputs() {
            const duration = parseInt(durationInput.value) || 1;

            // Durasi LC tidak boleh melebihi durasi sewa kamar
            lcHours.max = duration;
            if ((parseInt(lcHours.value) || 1) > duration) lcHours.value = duration;
            if ((parseInt(lcHours.value) || 0) < 1) lcHours.value = 1;

            // Jika ada personel dicentang, jumlah orang = jumlah personel (dikunci)
            const checked = checkedCompanions();
            if (checked.length > 0) {
                lcQty.max = Math.max(4, checked.length);
                lcQty.value = checked.length;
                lcQty.readOnly = true;
            } else {
                lcQty.max = 4;
                lcQty.readOnly = false;
                if ((parseInt(lcQty.value) || 0) < 1) lcQty.value = 1;
            }

            refreshStepper(lcHours);
            refreshStepper(lcQty);
        }

        function calculateTotal() {
            let roomCost = 0;
            const packageId = packageSelector.value;
            const duration = parseInt(durationInput.value) || 1;

            if (packageId) {
                const opt = packageSelector.options[packageSelector.selectedIndex];
                roomCost = parseFloat(opt.getAttribute('data-price')) || 0;
            } else {
                const opt = roomSelector.options[roomSelector.selectedIndex];
                const pricePerHour = parseFloat(opt.getAttribute('data-price')) || 0;
                roomCost = pricePerHour * duration;
            }

            // FIX: LC dihitung hanya dari tarif personel terpilih x durasi (0 jika belum ada personel dipilih)
            let lcCost = 0;
            let lcDetail = '';
            if (lcToggle.checked) {
                if (packageId) {
                    lcDetail = 'LC mengikuti ketentuan paket';
                } else {
                    const hours = parseInt(lcHours.value) || 1;
                    const checked = checkedCompanions();

                    if (checked.length > 0) {
                        let ratePerHourTotal = 0;
                        checked.forEach(cb => { ratePerHourTotal += parseFloat(cb.getAttribute('data-price')) || 0; });
                        lcCost = ratePerHourTotal * hours;
                        lcDetail = checked.length + ' LC pilihan x ' + hours + ' jam (' + formatRp(ratePerHourTotal) + '/jam)';
                    } else {
                        lcCost = 0;
                        lcDetail = 'Belum ada personel LC dipilih';
                    }
                }
            }

            // Preorder F&B calculation
            let fnbCost = 0;
            preorderInputs.forEach(input => {
                const qty = parseInt(input.value) || 0;
                const price = parseFloat(input.getAttribute('data-price')) || 0;
                fnbCost += (qty * price);
            });

            const grandTotal = roomCost + lcCost + fnbCost;

            summaryRoom.textContent = formatRp(roomCost);
            summaryLc.textContent = formatRp(lcCost);
            summaryLcDetail.textContent = lcDetail;
            summaryFnb.textContent = formatRp(fnbCost);
            summaryGrand.textContent = formatRp(grandTotal);

            // Update link WhatsApp Kasir secara real-time sesuai isi form (atau template standar bila belum diisi)
            const waBtn = document.getElementById('wa-direct-btn');
            if (waBtn) {
                @php
                    $cleanCashierWa = preg_replace('/[^0-9]/', '', config('services.whatsapp.cashier_number', '6281274241875'));
                @endphp
                const cashierWa = @json($cleanCashierWa);
                const customerName = (document.querySelector('input[name="customer_name"]')?.value || '').trim();
                const roomText = roomSelector.value ? roomSelector.options[roomSelector.selectedIndex].text.trim() : '';
                const pkgText = packageSelector.value ? packageSelector.options[packageSelector.selectedIndex].text.trim() : '';
                const startDate = document.getElementById('start_date')?.value || '';
                const startHour = document.getElementById('start_hour')?.value || '';

                const preorderLines = [];
                preorderInputs.forEach(input => {
                    const qty = parseInt(input.value) || 0;
                    if (qty > 0) {
                        const card = input.closest('.flex-col');
                        const prodName = card?.querySelector('p')?.textContent?.trim() || 'Item';
                        preorderLines.push(`- ${prodName} (${qty}x)`);
                    }
                });

                let msg;
                if (!customerName && !roomText && !pkgText && preorderLines.length === 0) {
                    msg = "Halo Kasir HY Karaoke & Lounge,\nSaya ingin konfirmasi / menanyakan ketersediaan reservasi room karaoke.";
                } else {
                    msg = "Halo Kasir HY Karaoke & Lounge,\nSaya ingin konfirmasi / konsultasi reservasi:\n\n";
                    if (customerName) msg += `Nama Pemesan: ${customerName}\n`;
                    if (pkgText) msg += `Paket: ${pkgText}\n`;
                    if (roomText) msg += `Pilihan Room: ${roomText}\n`;
                    if (startDate || startHour) msg += `Tanggal & Jam: ${startDate} ${startHour} WIB (${duration} Jam)\n`;
                    if (preorderLines.length > 0) msg += `\nPre-Order Menu/Miras:\n${preorderLines.join('\n')}\n`;
                    msg += `\nEstimasi Total: ${formatRp(grandTotal)}`;
                }
                waBtn.href = `https://wa.me/${cashierWa}?text=${encodeURIComponent(msg)}`;
            }
        }

        function syncLcPanel() {
            lcContainer.classList.toggle('hidden', !lcToggle.checked);
        }

        function updateRoomPreview() {
            const img = document.getElementById('room-preview-img');
            const placeholder = document.getElementById('room-preview-placeholder');
            const placeholderText = document.getElementById('room-preview-placeholder-text');
            if (!img || !placeholder) return;
            const opt = roomSelector.options[roomSelector.selectedIndex];
            const imgUrl = opt ? (opt.getAttribute('data-image') || '') : '';
            if (imgUrl) {
                img.src = imgUrl;
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                img.src = '';
                img.classList.add('hidden');
                placeholder.classList.remove('hidden');
                if (placeholderText) {
                    placeholderText.textContent = roomSelector.value
                        ? 'Foto ruangan belum tersedia untuk kamar ini'
                        : 'Pilih kamar karaoke di atas untuk melihat tampilan ruangan';
                }
            }
        }

        function onAnyChange() {
            updateRoomPreview();
            syncLcInputs();
            calculateTotal();
        }

        // Toggle LC
        lcToggle.addEventListener('change', function() {
            syncLcPanel();
            onAnyChange();
        });

        packageSelector.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            const roomType = opt.getAttribute('data-room-type');
            if (roomType) {
                // Auto-select corresponding room
                for (let i = 0; i < roomSelector.options.length; i++) {
                    if (roomSelector.options[i].getAttribute('data-type') === roomType) {
                        roomSelector.selectedIndex = i;
                        break;
                    }
                }
            }
            onAnyChange();
        });

        roomSelector.addEventListener('change', onAnyChange);
        durationInput.addEventListener('change', onAnyChange);
        durationInput.addEventListener('input', onAnyChange);
        lcQty.addEventListener('change', onAnyChange);
        lcHours.addEventListener('change', onAnyChange);
        lcHours.addEventListener('input', onAnyChange);
        companionBoxes.forEach(cb => cb.addEventListener('change', onAnyChange));
        preorderInputs.forEach(inp => {
            inp.addEventListener('input', calculateTotal);
            inp.addEventListener('change', calculateTotal);
        });
        document.querySelector('input[name="customer_name"]')?.addEventListener('input', calculateTotal);
        document.getElementById('start_date')?.addEventListener('change', calculateTotal);
        document.getElementById('start_hour')?.addEventListener('change', calculateTotal);

        // Initial state (juga saat halaman kembali dengan old input setelah error)
        syncLcPanel();
        onAnyChange();
    });
</script>
@endpush
@endsection