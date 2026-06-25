@extends('layouts.dashboard')

@section('page_title', 'Eco Marketplace')

@section('dashboard_content')
<div x-data="marketplace()" x-init="init()" class="space-y-8">

    <!-- PAGE HEADER -->
    <div class="glass-card rounded-3xl p-8 relative overflow-hidden">
        <div class="absolute -right-12 -top-12 w-56 h-56 bg-sky-200 rounded-full mix-blend-multiply blur-3xl opacity-40 pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-black text-slate-800">🛍️ Eco Marketplace</h1>
                <p class="text-slate-500 font-medium mt-1">Temukan produk ramah lingkungan dan hasil daur ulang terbaik</p>
            </div>
            <button @click="showSellModal = true" class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-brand-500 to-teal-500 text-white font-black rounded-xl hover:scale-[1.02] shadow-lg shadow-brand-500/20 transition-all shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Jual Produk
            </button>
        </div>
    </div>

    <!-- PROMO BANNER -->
    <div class="bg-gradient-to-r from-brand-600 to-teal-600 rounded-3xl p-8 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_rgba(255,255,255,0.1),_transparent)]"></div>
        <div class="relative z-10 flex items-center justify-between gap-6">
            <div>
                <p class="text-brand-100 text-sm font-bold uppercase tracking-widest mb-2">🔥 Promo Minggu Ini</p>
                <h2 class="text-2xl font-black mb-1">Hemat hingga 50% produk eco-friendly!</h2>
                <p class="text-brand-100 font-medium text-sm">Stok terbatas. Bayar dengan Eco-Points & dapatkan double poin!</p>
            </div>
            <div class="shrink-0 text-center hidden md:block">
                <p class="text-5xl font-black">50%</p>
                <p class="text-brand-100 font-bold uppercase tracking-widest text-xs">OFF</p>
            </div>
        </div>
    </div>

    <!-- FILTER & SEARCH -->
    <div class="flex flex-col md:flex-row gap-4 items-center">
        <div class="relative flex-1 w-full">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input x-model="searchQuery" @input.debounce.400ms="fetchProducts()" type="text" placeholder="Cari produk eco..." class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 bg-white font-medium focus:outline-none focus:ring-2 focus:ring-brand-400">
        </div>
        <select x-model="filterCategory" @change="fetchProducts()" class="w-full md:w-auto px-4 py-3 rounded-xl border border-slate-200 bg-white font-medium focus:outline-none focus:ring-2 focus:ring-brand-400">
            <option value="">Semua Kategori</option>
            <option>Gaya Hidup Ramah Lingkungan</option>
            <option>Produk Daur Ulang</option>
            <option>Furnitur Daur Ulang</option>
        </select>
        <select x-model="sortBy" @change="fetchProducts()" class="w-full md:w-auto px-4 py-3 rounded-xl border border-slate-200 bg-white font-medium focus:outline-none focus:ring-2 focus:ring-brand-400">
            <option value="created_at">Terbaru</option>
            <option value="price_asc">Harga Terendah</option>
            <option value="price_desc">Harga Tertinggi</option>
        </select>
    </div>

    <!-- PRODUCT GRID -->
    <div>
        <template x-if="loading">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <template x-for="i in 8" :key="i">
                    <div class="bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm animate-pulse">
                        <div class="h-44 bg-slate-200"></div>
                        <div class="p-4 space-y-3"><div class="h-4 bg-slate-200 rounded-full w-3/4"></div><div class="h-3 bg-slate-200 rounded-full w-full"></div><div class="h-8 bg-slate-200 rounded-xl w-full"></div></div>
                    </div>
                </template>
            </div>
        </template>
        <template x-if="!loading">
            <div>
                <template x-if="products.length === 0">
                    <div class="text-center py-20"><p class="text-5xl mb-4">🛍️</p><p class="text-slate-500 font-semibold">Belum ada produk ditemukan.</p></div>
                </template>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <template x-for="product in products" :key="product.id">
                        <div class="bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all group">
                            <div class="relative h-44 overflow-hidden bg-slate-100">
                                <img :src="product.image || 'https://via.placeholder.com/400x300?text=Eco'" :alt="product.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute top-3 left-3"><span class="bg-white/90 backdrop-blur text-brand-700 text-[10px] font-black px-2 py-1 rounded-full" x-text="product.category"></span></div>
                                <button @click="toggleFavorite(product)" class="absolute top-3 right-3 w-8 h-8 bg-white/90 backdrop-blur rounded-full flex items-center justify-center" :class="product.is_favorited ? 'text-red-500' : 'text-slate-400'">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                                </button>
                            </div>
                            <div class="p-4 space-y-3">
                                <h4 class="font-black text-slate-800 leading-snug text-sm" x-text="product.name"></h4>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-brand-600 font-black text-base" x-text="'Rp ' + Number(product.price).toLocaleString('id-ID')"></p>
                                        <p class="text-slate-400 text-[10px] font-bold" x-text="'Atau ' + product.price_points + ' Poin'"></p>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400" x-text="'Stok: ' + product.stock"></span>
                                </div>
                                <button @click="selectedProduct = product; showBuyModal = true" :disabled="product.stock <= 0"
                                    class="w-full py-2.5 bg-gradient-to-r from-brand-500 to-teal-500 text-white font-black rounded-xl text-sm shadow-md shadow-brand-500/20 disabled:opacity-50 disabled:cursor-not-allowed transition-all hover:scale-[1.02]">
                                    <span x-text="product.stock > 0 ? 'Beli Sekarang' : 'Stok Habis'"></span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </template>
    </div>

    <!-- BUY MODAL -->
    <template x-if="showBuyModal && selectedProduct">
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showBuyModal = false"></div>
            <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl relative z-10 p-8 space-y-5">
                <div class="flex justify-between items-start">
                    <h3 class="text-xl font-black text-slate-800">Konfirmasi Pembelian</h3>
                    <button @click="showBuyModal = false" class="w-8 h-8 bg-slate-100 rounded-full flex items-center justify-center text-slate-500">✕</button>
                </div>
                <div class="flex gap-4 bg-slate-50 rounded-2xl p-4">
                    <img :src="selectedProduct.image" class="w-20 h-20 rounded-xl object-cover shrink-0">
                    <div>
                        <h4 class="font-black text-slate-800 text-sm" x-text="selectedProduct.name"></h4>
                        <p class="text-brand-600 font-black mt-1" x-text="'Rp ' + Number(selectedProduct.price).toLocaleString('id-ID')"></p>
                        <p class="text-slate-400 text-[10px] font-bold" x-text="'Atau ' + selectedProduct.price_points + ' Eco-Points'"></p>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Metode Pembayaran</label>
                    <select x-model="paymentMethod" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-medium focus:outline-none focus:ring-2 focus:ring-brand-400">
                        <option value="money">Uang Tunai / Transfer</option>
                        <option value="points">Eco-Points</option>
                    </select>
                </div>
                <div class="flex gap-3">
                    <button @click="showBuyModal = false" class="flex-1 py-3 bg-slate-100 text-slate-700 font-bold rounded-xl">Batal</button>
                    <button @click="buyProduct()" :disabled="isBuying" class="flex-1 py-3 bg-gradient-to-r from-brand-500 to-teal-500 text-white font-black rounded-xl shadow-lg disabled:opacity-60">
                        <span x-text="isBuying ? 'Memproses...' : 'Bayar Sekarang'"></span>
                    </button>
                </div>
            </div>
        </div>
    </template>

    <!-- SELL MODAL -->
    <template x-if="showSellModal">
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showSellModal = false"></div>
            <div class="bg-white rounded-3xl w-full max-w-lg shadow-2xl relative z-10 p-8 space-y-5 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-start">
                    <h3 class="text-xl font-black text-slate-800">Jual Produk Eco</h3>
                    <button @click="showSellModal = false" class="w-8 h-8 bg-slate-100 rounded-full flex items-center justify-center text-slate-500">✕</button>
                </div>
                <form @submit.prevent="submitProduct()" class="space-y-4">
                    <div><label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Nama Produk</label><input x-model="sellForm.name" type="text" required placeholder="Nama produk Anda" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 font-medium focus:outline-none focus:ring-2 focus:ring-brand-400"></div>
                    <div class="grid grid-cols-2 gap-4">
                        <div><label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Harga (Rp)</label><input x-model="sellForm.price" type="number" min="0" required placeholder="50000" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 font-medium focus:outline-none focus:ring-2 focus:ring-brand-400"></div>
                        <div><label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Stok</label><input x-model="sellForm.stock" type="number" min="1" required placeholder="10" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 font-medium focus:outline-none focus:ring-2 focus:ring-brand-400"></div>
                    </div>
                    <div><label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Kategori</label>
                        <select x-model="sellForm.category" required class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 font-medium focus:outline-none focus:ring-2 focus:ring-brand-400">
                            <option value="">Pilih kategori</option><option>Gaya Hidup Ramah Lingkungan</option><option>Produk Daur Ulang</option><option>Furnitur Daur Ulang</option>
                        </select>
                    </div>
                    <div><label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Deskripsi</label><textarea x-model="sellForm.description" rows="3" required placeholder="Ceritakan keunggulan produk Anda..." class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 font-medium focus:outline-none focus:ring-2 focus:ring-brand-400 resize-none"></textarea></div>
                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="showSellModal = false" class="flex-1 py-3 bg-slate-100 text-slate-700 font-bold rounded-xl">Batal</button>
                        <button type="submit" :disabled="isSubmitting" class="flex-1 py-3 bg-gradient-to-r from-brand-500 to-teal-500 text-white font-black rounded-xl shadow-lg disabled:opacity-60">
                            <span x-text="isSubmitting ? 'Mengunggah...' : 'Listing Sekarang'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('marketplace', () => ({
        products: [], loading: true, searchQuery: '', filterCategory: '', sortBy: 'created_at',
        showBuyModal: false, showSellModal: false, selectedProduct: null, paymentMethod: 'money',
        isBuying: false, isSubmitting: false,
        sellForm: { name: '', price: '', stock: '', category: '', description: '' },

        async init() { await this.fetchProducts(); },

        async fetchProducts() {
            this.loading = true;
            try {
                const token = localStorage.getItem('token');
                const params = new URLSearchParams();
                if (this.searchQuery) params.set('search', this.searchQuery);
                if (this.filterCategory) params.set('category', this.filterCategory);
                params.set('sort', this.sortBy);
                const res = await fetch('/api/marketplace/products?' + params, {
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
                });
                if (res.ok) { const d = await res.json(); this.products = d.products || d.data || d || []; }
            } catch(e) { console.error(e); } finally { this.loading = false; }
        },

        async toggleFavorite(product) {
            try {
                const token = localStorage.getItem('token');
                await fetch('/api/marketplace/products/' + product.id + '/favorite', { method: 'POST', headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' } });
                product.is_favorited = !product.is_favorited;
            } catch(e) { console.error(e); }
        },

        async buyProduct() {
            this.isBuying = true;
            try {
                const token = localStorage.getItem('token');
                const res = await fetch('/api/marketplace/products/' + this.selectedProduct.id + '/buy', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ payment_method: this.paymentMethod })
                });
                const data = await res.json();
                if (res.ok) { Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Pembelian berhasil.', confirmButtonColor: '#22c55e' }); this.showBuyModal = false; this.fetchProducts(); }
                else { Swal.fire({ icon: 'error', title: 'Gagal', text: data.message || 'Terjadi kesalahan.', confirmButtonColor: '#22c55e' }); }
            } catch(e) { console.error(e); } finally { this.isBuying = false; }
        },

        async submitProduct() {
            this.isSubmitting = true;
            try {
                const token = localStorage.getItem('token');
                const res = await fetch('/api/marketplace/products', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.sellForm)
                });
                const data = await res.json();
                if (res.ok) { Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Produk berhasil didaftarkan.', confirmButtonColor: '#22c55e' }); this.showSellModal = false; this.sellForm = { name:'',price:'',stock:'',category:'',description:'' }; this.fetchProducts(); }
                else { Swal.fire({ icon: 'error', title: 'Gagal', text: data.message || 'Data tidak lengkap.', confirmButtonColor: '#22c55e' }); }
            } catch(e) { console.error(e); } finally { this.isSubmitting = false; }
        }
    }));
});
</script>
@endsection
