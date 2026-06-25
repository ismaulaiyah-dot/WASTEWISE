@extends('layouts.dashboard')

@section('page_title', 'Waste Exchange')

@section('dashboard_content')
<div x-data="wasteExchange()" x-init="init()" class="space-y-8">

    <!-- PAGE HEADER -->
    <div class="glass-card rounded-3xl p-8 relative overflow-hidden">
        <div class="absolute -right-12 -top-12 w-56 h-56 bg-teal-200 rounded-full mix-blend-multiply blur-3xl opacity-40 pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-black text-slate-800">♻️ Waste Exchange</h1>
                <p class="text-slate-500 font-medium mt-1">Circular Economy Hub — salurkan sampahmu ke mitra industri & UMKM</p>
            </div>
            <button @click="showUploadModal = true" class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-teal-500 to-brand-500 text-white font-black rounded-xl hover:scale-[1.02] shadow-lg transition-all shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                Upload Sampah
            </button>
        </div>
    </div>

    <!-- STATS BANNER -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="glass-card rounded-2xl p-5 text-center">
            <p class="text-3xl font-black text-teal-600" x-text="stats.totalExchanges || 0"></p>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Total Tukar</p>
        </div>
        <div class="glass-card rounded-2xl p-5 text-center">
            <p class="text-3xl font-black text-brand-600" x-text="(stats.totalWeight || 0) + ' kg'"></p>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Total Berat</p>
        </div>
        <div class="glass-card rounded-2xl p-5 text-center">
            <p class="text-3xl font-black text-blue-600" x-text="partnerDemands.length"></p>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Permintaan Mitra</p>
        </div>
        <div class="glass-card rounded-2xl p-5 text-center">
            <p class="text-3xl font-black text-purple-600" x-text="matches.length"></p>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Kecocokan AI</p>
        </div>
    </div>

    <!-- AI MATCH SECTION -->
    <div x-show="matches.length > 0" class="glass-card rounded-3xl p-8">
        <h3 class="text-xl font-black text-slate-800 mb-1 flex items-center gap-2">
            🤖 AI Matchmaking — Kecocokan Terbaik Untukmu
        </h3>
        <p class="text-slate-400 text-sm font-medium mb-6">Sistem AI kami menghitung skor kecocokan berdasarkan kategori, berat, dan lokasi.</p>
        <div class="space-y-4">
            <template x-for="match in matches" :key="match.exchange_id + '-' + match.demand_id">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 bg-gradient-to-r from-brand-50 to-teal-50 border border-brand-100 rounded-2xl p-5">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-xs font-black bg-brand-500 text-white px-2.5 py-1 rounded-full">Match Found</span>
                            <span class="text-sm font-black text-brand-600" x-text="match.score + '% Compatibility'"></span>
                        </div>
                        <p class="text-slate-700 font-bold text-sm" x-text="'Sampahmu (' + match.category + ', ' + match.weight + ' kg) cocok dengan permintaan ' + match.partner_name"></p>
                        <p class="text-slate-500 text-xs font-medium" x-text="match.partner_type + ' • ' + match.location"></p>
                    </div>
                    <div class="shrink-0">
                        <div class="w-16 h-16 rounded-2xl bg-white border border-brand-100 flex flex-col items-center justify-center shadow-sm">
                            <p class="text-xl font-black text-brand-600" x-text="match.score + '%'"></p>
                            <p class="text-[9px] font-bold text-slate-400">Match</p>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- TABS -->
    <div class="flex gap-2 border-b border-slate-200">
        <button @click="activeTab = 'listings'" class="px-6 py-3 font-bold text-sm transition-all"
            :class="activeTab === 'listings' ? 'border-b-2 border-brand-500 text-brand-600' : 'text-slate-500 hover:text-slate-700'">Semua Listing</button>
        <button @click="activeTab = 'mine'" class="px-6 py-3 font-bold text-sm transition-all"
            :class="activeTab === 'mine' ? 'border-b-2 border-brand-500 text-brand-600' : 'text-slate-500 hover:text-slate-700'">Listing Saya</button>
        <button @click="activeTab = 'demands'" class="px-6 py-3 font-bold text-sm transition-all"
            :class="activeTab === 'demands' ? 'border-b-2 border-brand-500 text-brand-600' : 'text-slate-500 hover:text-slate-700'">Permintaan Mitra</button>
    </div>

    <!-- TAB CONTENT: LISTINGS -->
    <div x-show="activeTab === 'listings'">
        <template x-if="loading"><div class="text-center py-12 text-slate-400 font-semibold">Memuat data...</div></template>
        <template x-if="!loading && listings.length === 0">
            <div class="text-center py-16"><p class="text-4xl mb-3">📦</p><p class="text-slate-500 font-semibold">Belum ada listing sampah tersedia.</p></div>
        </template>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="item in listings" :key="item.id">
                <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <span class="text-xs font-black bg-teal-100 text-teal-700 px-2.5 py-1 rounded-full" x-text="item.waste_category?.category_name || 'Sampah'"></span>
                            <h4 class="font-black text-slate-800 mt-2" x-text="item.description || 'Sampah daur ulang'"></h4>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded-full"
                            :class="item.status === 'available' ? 'bg-green-100 text-green-700' : item.status === 'matched' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-500'"
                            x-text="item.status"></span>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-sm mb-4">
                        <div class="bg-slate-50 rounded-xl p-3"><p class="text-xs font-bold text-slate-400 uppercase">Berat</p><p class="font-black text-slate-700" x-text="item.weight + ' kg'"></p></div>
                        <div class="bg-slate-50 rounded-xl p-3"><p class="text-xs font-bold text-slate-400 uppercase">Kondisi</p><p class="font-black text-slate-700 capitalize" x-text="item.condition"></p></div>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-slate-400 font-medium">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        <span x-text="item.location || 'Lokasi tidak dicantumkan'"></span>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- TAB CONTENT: MY LISTINGS -->
    <div x-show="activeTab === 'mine'">
        <template x-if="myListings.length === 0">
            <div class="text-center py-16"><p class="text-4xl mb-3">📤</p><p class="text-slate-500 font-semibold">Kamu belum pernah mengupload sampah untuk ditukar.</p><button @click="showUploadModal = true" class="mt-4 px-6 py-2.5 bg-brand-500 text-white font-bold rounded-xl">Upload Sekarang</button></div>
        </template>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="item in myListings" :key="item.id">
                <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all">
                    <div class="flex items-start justify-between mb-4">
                        <span class="text-xs font-black bg-teal-100 text-teal-700 px-2.5 py-1 rounded-full" x-text="item.waste_category?.category_name || 'Sampah'"></span>
                        <span class="text-xs font-bold px-2 py-1 rounded-full"
                            :class="item.status === 'available' ? 'bg-green-100 text-green-700' : item.status === 'matched' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-500'"
                            x-text="item.status"></span>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="bg-slate-50 rounded-xl p-3"><p class="text-xs font-bold text-slate-400 uppercase">Berat</p><p class="font-black text-slate-700" x-text="item.weight + ' kg'"></p></div>
                        <div class="bg-slate-50 rounded-xl p-3"><p class="text-xs font-bold text-slate-400 uppercase">Kondisi</p><p class="font-black text-slate-700 capitalize" x-text="item.condition"></p></div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- TAB CONTENT: PARTNER DEMANDS -->
    <div x-show="activeTab === 'demands'">
        <template x-if="partnerDemands.length === 0">
            <div class="text-center py-16"><p class="text-4xl mb-3">🏭</p><p class="text-slate-500 font-semibold">Belum ada permintaan dari mitra industri.</p></div>
        </template>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <template x-for="demand in partnerDemands" :key="demand.id">
                <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl">🏭</div>
                        <div>
                            <h4 class="font-black text-slate-800" x-text="demand.partner_name"></h4>
                            <span class="text-xs font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full" x-text="demand.partner_type"></span>
                        </div>
                    </div>
                    <p class="text-slate-500 text-sm font-medium mb-4" x-text="demand.description"></p>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-slate-50 rounded-xl p-3"><p class="text-xs font-bold text-slate-400 uppercase">Kategori Dibutuhkan</p><p class="font-black text-slate-700 text-sm" x-text="demand.waste_category?.category_name || '-'"></p></div>
                        <div class="bg-slate-50 rounded-xl p-3"><p class="text-xs font-bold text-slate-400 uppercase">Target Berat</p><p class="font-black text-slate-700 text-sm" x-text="demand.required_weight + ' kg'"></p></div>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium mt-3">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        <span x-text="demand.location"></span>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- UPLOAD MODAL -->
    <template x-if="showUploadModal">
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showUploadModal = false"></div>
            <div class="bg-white rounded-3xl w-full max-w-lg shadow-2xl relative z-10 p-8 space-y-5 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-start">
                    <h3 class="text-xl font-black text-slate-800">Upload Sampah untuk Ditukar</h3>
                    <button @click="showUploadModal = false" class="w-8 h-8 bg-slate-100 rounded-full flex items-center justify-center text-slate-500">✕</button>
                </div>
                <form @submit.prevent="submitExchange()" class="space-y-4">
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Kategori Sampah</label>
                        <select x-model="exchangeForm.waste_category_id" required class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 font-medium focus:outline-none focus:ring-2 focus:ring-brand-400">
                            <option value="">Pilih kategori sampah</option>
                            <template x-for="cat in categories" :key="cat.id">
                                <option :value="cat.id" x-text="cat.category_name"></option>
                            </template>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Berat (kg)</label>
                            <input x-model="exchangeForm.weight" type="number" step="0.1" min="0.1" required placeholder="Contoh: 5.5" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 font-medium focus:outline-none focus:ring-2 focus:ring-brand-400">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Kondisi</label>
                            <select x-model="exchangeForm.condition" required class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 font-medium focus:outline-none focus:ring-2 focus:ring-brand-400">
                                <option value="">Pilih kondisi</option>
                                <option value="bersih">Bersih</option>
                                <option value="kotor">Kotor</option>
                                <option value="campuran">Campuran</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Lokasi Pickup</label>
                        <input x-model="exchangeForm.location" type="text" required placeholder="Kota / Kelurahan" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 font-medium focus:outline-none focus:ring-2 focus:ring-brand-400">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Deskripsi Tambahan</label>
                        <textarea x-model="exchangeForm.description" rows="3" placeholder="Jelaskan kondisi sampah secara singkat..." class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 font-medium focus:outline-none focus:ring-2 focus:ring-brand-400 resize-none"></textarea>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="showUploadModal = false" class="flex-1 py-3 bg-slate-100 text-slate-700 font-bold rounded-xl">Batal</button>
                        <button type="submit" :disabled="isSubmitting" class="flex-1 py-3 bg-gradient-to-r from-teal-500 to-brand-500 text-white font-black rounded-xl shadow-lg disabled:opacity-60">
                            <span x-text="isSubmitting ? 'Mengunggah...' : 'Upload & Listing'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('wasteExchange', () => ({
        listings: [], myListings: [], partnerDemands: [], matches: [],
        stats: {}, categories: [], loading: true,
        activeTab: 'listings', showUploadModal: false, isSubmitting: false,
        exchangeForm: { waste_category_id: '', weight: '', condition: '', location: '', description: '' },

        async init() {
            const token = localStorage.getItem('token');
            const h = { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' };
            try {
                const [listRes, mineRes, demandRes, matchRes, statsRes, catRes] = await Promise.all([
                    fetch('/api/exchange/listings', { headers: h }),
                    fetch('/api/exchange/my-listings', { headers: h }),
                    fetch('/api/exchange/partner-demands', { headers: h }),
                    fetch('/api/exchange/matches', { headers: h }),
                    fetch('/api/exchange/statistics', { headers: h }),
                    fetch('/api/categories', { headers: h })
                ]);
                if (listRes.ok) { const d = await listRes.json(); this.listings = d.listings || d.data || d || []; }
                if (mineRes.ok) { const d = await mineRes.json(); this.myListings = d.listings || d.data || d || []; }
                if (demandRes.ok) { const d = await demandRes.json(); this.partnerDemands = d.demands || d.data || d || []; }
                if (matchRes.ok) { const d = await matchRes.json(); this.matches = d.matches || d || []; }
                if (statsRes.ok) { const d = await statsRes.json(); this.stats = d; }
                if (catRes.ok) { const d = await catRes.json(); this.categories = d.categories || d.data || d || []; }
            } catch(e) { console.error(e); } finally { this.loading = false; }
        },

        async submitExchange() {
            this.isSubmitting = true;
            try {
                const token = localStorage.getItem('token');
                const res = await fetch('/api/exchange/listings', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.exchangeForm)
                });
                const data = await res.json();
                if (res.ok) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Sampahmu berhasil dilisting untuk ditukar.', confirmButtonColor: '#22c55e' });
                    this.showUploadModal = false;
                    this.exchangeForm = { waste_category_id:'',weight:'',condition:'',location:'',description:'' };
                    this.init();
                } else { Swal.fire({ icon: 'error', title: 'Gagal', text: data.message || 'Data tidak lengkap.', confirmButtonColor: '#22c55e' }); }
            } catch(e) { console.error(e); } finally { this.isSubmitting = false; }
        }
    }));
});
</script>
@endsection
