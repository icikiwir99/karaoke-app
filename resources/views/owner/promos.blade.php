@extends('layouts.admin')

@section('title', 'Kelola Promo & Penawaran Spesial - Owner Area')
@section('header_title', 'Kelola Promo & Penawaran Spesial')
@section('header_subtitle', 'Tambah, ubah, aktifkan/nonaktifkan promo, serta unggah banner promo yang tampil di halaman pelanggan')

@section('content')
<div class="space-y-6">
    <!-- Action Bar -->
    <div class="bg-[#0c1222] border border-slate-800 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold text-slate-300">Total Promo Terdaftar: <span class="text-amber-400 font-mono font-bold">{{ $promos->count() }} Promo</span></span>
            <p class="text-[11px] text-slate-500">Promo berstatus Aktif akan langsung muncul di Beranda &amp; halaman Promo pelanggan.</p>
        </div>

        <button type="button" onclick="openModal('addPromoModal')"
            class="px-4 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white text-xs font-black rounded-xl shadow-lg shadow-purple-600/25 transition-all">
            <i class="fa-solid fa-plus mr-1.5"></i> Tambah Promo Baru
        </button>
    </div>

    <!-- Promos Grid -->
    @if($promos->isEmpty())
        <div class="bg-[#0c1222] border border-slate-800 rounded-2xl p-12 text-center text-slate-500 text-xs">
            Belum ada promo yang terdaftar. Klik "Tambah Promo Baru" untuk membuat promo.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($promos as $promo)
                <div class="bg-[#0c1222] border {{ $promo->is_active ? 'border-purple-500/30' : 'border-slate-800 opacity-75' }} rounded-2xl p-5 flex flex-col justify-between shadow-xl">
                    <div>
                        <div class="aspect-[16/9] w-full overflow-hidden rounded-xl bg-slate-900 border border-slate-800 mb-4 relative flex items-center justify-center">
                            @if($promo->image_url)
                                <img src="{{ $promo->image_url }}" alt="{{ $promo->title }}" loading="lazy"
                                    class="object-cover w-full h-full"
                                    onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                <div class="hidden w-full h-full flex items-center justify-center text-purple-400/50 text-3xl">
                                    <i class="fa-solid fa-tags"></i>
                                </div>
                            @else
                                <div class="w-full h-full flex items-center justify-center text-purple-400/50 text-3xl">
                                    <i class="fa-solid fa-tags"></i>
                                </div>
                            @endif

                            <span class="z-10 absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider {{ $promo->is_active ? 'bg-emerald-500/90 text-slate-950' : 'bg-slate-700/90 text-slate-300' }}">
                                {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            @if($promo->badge)
                                <span class="z-10 absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-amber-500/90 text-slate-950">
                                    {{ $promo->badge }}
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <h3 class="text-base font-bold text-white line-clamp-1">{{ $promo->title }}</h3>
                            @if($promo->discount_text)
                                <span class="text-xs font-bold text-purple-400 font-mono shrink-0">{{ $promo->discount_text }}</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed mb-3">{{ $promo->description }}</p>
                    </div>

                    <div class="pt-4 border-t border-slate-800 flex items-center justify-between gap-2">
                        <form method="POST" action="{{ route('owner.promos.toggle', $promo->id) }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg text-[11px] font-bold transition-all {{ $promo->is_active ? 'bg-slate-800 hover:bg-slate-700 text-amber-300' : 'bg-emerald-600/20 hover:bg-emerald-600 text-emerald-300 hover:text-white border border-emerald-500/30' }}">
                                <i class="fa-solid {{ $promo->is_active ? 'fa-eye-slash' : 'fa-eye' }} mr-1"></i>
                                {{ $promo->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>

                        <div class="flex items-center space-x-1.5">
                            <button type="button" onclick="openEditPromoModal({{ json_encode(array_merge($promo->toArray(), ['image_url' => $promo->image_url])) }})"
                                class="p-2 bg-slate-800 hover:bg-slate-700 text-purple-400 rounded-lg text-xs transition-all" title="Edit Promo">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <form method="POST" action="{{ route('owner.promos.delete', $promo->id) }}" onsubmit="return confirm('Yakin hapus promo ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 bg-slate-800 hover:bg-rose-900/60 text-slate-400 hover:text-rose-300 rounded-lg text-xs transition-all" title="Hapus Promo">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Add Promo Modal -->
<div id="addPromoModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-[#0c1222] border border-slate-800 rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button type="button" onclick="closeModal('addPromoModal')" class="absolute top-5 right-5 text-slate-400 hover:text-white">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>

        <div class="mb-5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-purple-400">MASTER PROMO</span>
            <h3 class="text-xl font-black text-white mt-0.5">Tambah Promo Baru</h3>
        </div>

        <form method="POST" action="{{ route('owner.promos.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Judul Promo *</label>
                <input type="text" name="title" required placeholder="Contoh: Happy Hour Diskon 30%"
                    class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-purple-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Badge Label</label>
                    <input type="text" name="badge" placeholder="Contoh: WEEKEND DEAL"
                        class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-purple-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Teks Diskon</label>
                    <input type="text" name="discount_text" placeholder="Contoh: HEMAT 30%"
                        class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-amber-400 font-mono font-bold focus:outline-none focus:border-purple-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Foto / Banner Promo (Opsional)</label>
                <input type="file" name="image_file" accept="image/*"
                    class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-purple-600/30 file:text-purple-300 hover:file:bg-purple-600/50 bg-slate-900 border border-slate-700 rounded-xl p-1.5">
                <input type="url" name="image" placeholder="Atau masukkan URL gambar (https://...)"
                    class="mt-2 w-full px-3.5 py-2 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-purple-500">
                <span class="text-[10px] text-slate-500 mt-1 block">Format JPG/PNG/WebP maksimal 5 MB. Rasio ideal 16:9.</span>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Deskripsi Promo *</label>
                <textarea name="description" rows="2" required placeholder="Jelaskan detail penawaran promo..."
                    class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-purple-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Syarat &amp; Ketentuan</label>
                <textarea name="terms" rows="2" placeholder="Opsional: Berlaku Senin - Kamis pukul 13.00 - 18.00 WIB..."
                    class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-purple-500"></textarea>
            </div>

            <label class="inline-flex items-center space-x-2 text-xs text-slate-300 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="rounded bg-slate-800 border-slate-700 text-purple-600 focus:ring-0">
                <span>Aktifkan promo langsung setelah disimpan</span>
            </label>

            <div class="pt-2">
                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-extrabold text-sm shadow-xl shadow-purple-600/30 transition-all">
                    Simpan Promo Baru
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Promo Modal -->
<div id="editPromoModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-[#0c1222] border border-slate-800 rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button type="button" onclick="closeModal('editPromoModal')" class="absolute top-5 right-5 text-slate-400 hover:text-white">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>

        <div class="mb-5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400">EDIT PROMO</span>
            <h3 class="text-xl font-black text-white mt-0.5">Perbarui Data Promo</h3>
        </div>

        <form method="POST" id="editPromoForm" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Judul Promo *</label>
                <input type="text" name="title" id="edit_promo_title" required
                    class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-purple-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Badge Label</label>
                    <input type="text" name="badge" id="edit_promo_badge"
                        class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-purple-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Teks Diskon</label>
                    <input type="text" name="discount_text" id="edit_promo_discount"
                        class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-amber-400 font-mono font-bold focus:outline-none focus:border-purple-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Ganti Foto / Banner Promo (Opsional)</label>
                <div id="edit_promo_preview_wrap" class="hidden aspect-[16/9] w-full overflow-hidden rounded-xl bg-slate-900 border border-slate-800 mb-2">
                    <img id="edit_promo_preview" src="" alt="Preview Promo" class="object-cover w-full h-full">
                </div>
                <input type="file" name="image_file" id="edit_promo_file" accept="image/*"
                    class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-500/20 file:text-amber-300 hover:file:bg-amber-500/30 bg-slate-900 border border-slate-700 rounded-xl p-1.5">
                <input type="url" name="image" id="edit_promo_image_url" placeholder="Atau masukkan URL gambar (https://...)"
                    class="mt-2 w-full px-3.5 py-2 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-purple-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Deskripsi Promo *</label>
                <textarea name="description" id="edit_promo_description" rows="2" required
                    class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-purple-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Syarat &amp; Ketentuan</label>
                <textarea name="terms" id="edit_promo_terms" rows="2"
                    class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-purple-500"></textarea>
            </div>

            <label class="inline-flex items-center space-x-2 text-xs text-slate-300 cursor-pointer">
                <input type="checkbox" name="is_active" id="edit_promo_active" value="1" class="rounded bg-slate-800 border-slate-700 text-purple-600 focus:ring-0">
                <span>Promo Aktif</span>
            </label>

            <div class="pt-2">
                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-black text-sm shadow-xl shadow-amber-500/20 transition-all">
                    Perbarui Data Promo
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function openEditPromoModal(promo) {
        document.getElementById('editPromoForm').action = "/owner/promos/" + promo.id;
        document.getElementById('edit_promo_title').value = promo.title || '';
        document.getElementById('edit_promo_badge').value = promo.badge || '';
        document.getElementById('edit_promo_discount').value = promo.discount_text || '';
        document.getElementById('edit_promo_description').value = promo.description || '';
        document.getElementById('edit_promo_terms').value = promo.terms || '';
        document.getElementById('edit_promo_active').checked = !!promo.is_active;
        document.getElementById('edit_promo_file').value = '';
        document.getElementById('edit_promo_image_url').value = (promo.image && promo.image.startsWith('http')) ? promo.image : '';

        const wrap = document.getElementById('edit_promo_preview_wrap');
        const img = document.getElementById('edit_promo_preview');
        if (promo.image_url) {
            img.src = promo.image_url;
            wrap.classList.remove('hidden');
        } else {
            img.src = '';
            wrap.classList.add('hidden');
        }

        openModal('editPromoModal');
    }
</script>
@endsection
