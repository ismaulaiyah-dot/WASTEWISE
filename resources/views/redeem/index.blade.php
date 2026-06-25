@extends('layouts.dashboard')

@section('page_title', 'Redeem Eco-Points')

@section('dashboard_content')
<div x-data="redeemPoints()" x-init="init()" class="space-y-8">

    <!-- POINTS DASHBOARD HEADER -->
    <div class="glass-card rounded-3xl p-8 relative overflow-hidden">
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-purple-200 rounded-full mix-blend-multiply blur-3xl opacity-40 pointer-events-none"></div>
        <div class="absolute -left-10 bottom-0 w-48 h-48 bg-amber-200 rounded-full mix-blend-multiply blur-3xl opacity-30 pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
            <div class="text-center md:text-left flex-1">
                <p class="text-slate-500 font-bold text-sm uppercase tracking-widest">Saldo Eco-Points Aktifmu</p>
                <h2 class="text-5xl font-black bg-clip-text text-transparent bg-gradient-to-r from-brand-500 to-teal-500 mt-1" x-text="(currentUser.eco_points || 0).toLocaleString('id-ID')"></h2>
                <p class="text-slate-400 text-sm font-medium mt-2">Tukarkan poinmu dengan voucher belanja, produk eco, atau benefit digital menarik!</p>
            </div>
            <div class="grid grid-cols-3 gap-4 shrink-0">
                <div class="bg-white/70 backdrop-blur rounded-2xl p-4 text-center border border-slate-100">
                    <p class="text-2xl font-black text-purple-600" x-text="stats.totalRedeemed || 0"></p>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Total Redeem</p>
                </div>
                <div class="bg-white/70 backdrop-blur rounded-2xl p-4 text-center border border-slate-100">
                    <p class="text-2xl font-black text-amber-600" x-text="stats.pointsRedeemed || 0"></p>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Poin Dipakai</p>
                </div>
                <div class="bg-white/70 backdrop-blur rounded-2xl p-4 text-center border border-slate-100">
                    <p class="text-2xl font-black text-teal-600" x-text="currentUser.level || 1"></p>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Level</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CATEGORY FILTER -->
    <div class="flex gap-3 flex-wrap">
        <template x-for="cat in categories" :key="cat">
            <button @click="activeCategory = cat; filterRewards()"
                class="px-5 py-2.5 rounded-full font-bold text-sm transition-all"
                :class="activeCategory === cat ? 'bg-brand-500 text-white shadow-lg shadow-brand-500/20' : 'bg-white text-slate-600 border border-slate-200 hover:border-brand-300'">
                <span x-text="catIcon(cat) + ' ' + cat"></span>
            </button>
        </template>
    </div>

    <!-- REWARDS GRID -->
    <div>
        <template x-if="loading">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <template x-for="i in 6" :key="i">
                    <div class="bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm animate-pulse">
                        <div class="h-44 bg-slate-200"></div>
                        <div class="p-5 space-y-3"><div class="h-4 bg-slate-200 rounded-full w-3/4"></div><div class="h-3 bg-slate-200 rounded-full w-full"></div><div class="h-10 bg-slate-200 rounded-xl w-full"></div></div>
                    </div>
                </template>
            </div>
        </template>
        <template x-if="!loading">
            <div>
                <template x-if="filteredRewards.length === 0">
                    <div class="text-center py-20"><p class="text-5xl mb-4">🎁</p><p class="text-slate-500 font-semibold">Tidak ada reward di kategori ini.</p></div>
                </template>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    <template x-for="reward in filteredRewards" :key="reward.id">
                        <div class="bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all group">
                            <div class="relative h-44 overflow-hidden bg-slate-100">
                                <img :src="reward.image || 'https://via.placeholder.com/400x300?text=Reward'" :alt="reward.title" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute top-3 left-3">
                                    <span class="bg-white/90 backdrop-blur text-xs font-black px-2.5 py-1 rounded-full"
                                        :class="reward.category === 'Voucher' ? 'text-purple-700' : reward.category === 'Produk Eco' ? 'text-brand-700' : 'text-amber-700'"
                                        x-text="catIcon(reward.category) + ' ' + reward.category"></span>
                                </div>
                                <template x-if="reward.stock <= 5 && reward.stock > 0">
                                    <div class="absolute top-3 right-3 bg-red-500 text-white text-[10px] font-black px-2 py-1 rounded-full">Hampir Habis!</div>
                                </template>
                            </div>
                            <div class="p-5 space-y-3">
                                <h4 class="font-black text-slate-800 text-sm leading-snug" x-text="reward.title"></h4>
                                <p class="text-slate-400 text-xs font-medium leading-relaxed line-clamp-2" x-text="reward.description"></p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-amber-500 text-base">⭐</span>
                                        <span class="font-black text-slate-800" x-text="Number(reward.points_required).toLocaleString('id-ID') + ' Poin'"></span>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400" x-text="'Stok: ' + reward.stock"></span>
                                </div>
                                <button @click="openRedeemModal(reward)"
                                    :disabled="(currentUser.eco_points || 0) < reward.points_required || reward.stock <= 0"
                                    class="w-full py-2.5 font-black rounded-xl text-sm transition-all"
                                    :class="(currentUser.eco_points || 0) >= reward.points_required && reward.stock > 0
                                        ? 'bg-gradient-to-r from-brand-500 to-teal-500 text-white hover:scale-[1.02] shadow-md shadow-brand-500/20'
                                        : 'bg-slate-100 text-slate-400 cursor-not-allowed'">
                                    <span x-text="reward.stock <= 0 ? 'Stok Habis' : (currentUser.eco_points || 0) >= reward.points_required ? 'Tukar Sekarang' : 'Poin Tidak Cukup'"></span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </template>
    </div>

    <!-- REDEMPTION HISTORY -->
    <div class="glass-card rounded-3xl p-8" x-show="redemptions.length > 0">
        <h3 class="text-xl font-black text-slate-800 mb-6">🕐 Riwayat Penukaran</h3>
        <div class="space-y-3">
            <template x-for="redemption in redemptions" :key="redemption.id">
                <div class="flex items-center justify-between bg-slate-50 rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-brand-100 flex items-center justify-center text-xl">🎁</div>
                        <div>
                            <h4 class="font-bold text-slate-800 text-sm" x-text="redemption.reward?.title || 'Reward'"></h4>
                            <p class="text-xs text-slate-400 font-medium" x-text="new Date(redemption.created_at).toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric'})"></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-black text-red-500 text-sm" x-text="'-' + redemption.points_used + ' Poin'"></p>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                            :class="redemption.status === 'success' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'"
                            x-text="redemption.status"></span>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- REDEEM CONFIRM MODAL -->
    <template x-if="showRedeemModal && selectedReward">
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showRedeemModal = false"></div>
            <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl relative z-10 p-8 space-y-6">
                <div class="flex justify-between items-start">
                    <h3 class="text-xl font-black text-slate-800">Konfirmasi Penukaran</h3>
                    <button @click="showRedeemModal = false" class="w-8 h-8 bg-slate-100 rounded-full flex items-center justify-center text-slate-500">✕</button>
                </div>
                <div class="flex gap-4 bg-slate-50 rounded-2xl p-4">
                    <img :src="selectedReward.image" class="w-20 h-20 rounded-xl object-cover shrink-0">
                    <div>
                        <h4 class="font-black text-slate-800 text-sm" x-text="selectedReward.title"></h4>
                        <p class="text-amber-500 font-black mt-1 flex items-center gap-1">
                            <span>⭐</span>
                            <span x-text="Number(selectedReward.points_required).toLocaleString('id-ID') + ' Poin'"></span>
                        </p>
                    </div>
                </div>
                <div class="bg-brand-50 border border-brand-100 rounded-2xl p-4 space-y-2">
                    <div class="flex justify-between text-sm font-semibold">
                        <span class="text-slate-600">Poin sebelum redeem</span>
                        <span class="text-slate-800 font-black" x-text="Number(currentUser.eco_points || 0).toLocaleString('id-ID')"></span>
                    </div>
                    <div class="flex justify-between text-sm font-semibold">
                        <span class="text-slate-600">Poin digunakan</span>
                        <span class="text-red-500 font-black" x-text="'- ' + Number(selectedReward.points_required).toLocaleString('id-ID')"></span>
                    </div>
                    <div class="border-t border-brand-200 pt-2 flex justify-between font-black">
                        <span class="text-slate-700">Sisa Poin</span>
                        <span class="text-brand-600" x-text="Number((currentUser.eco_points || 0) - selectedReward.points_required).toLocaleString('id-ID')"></span>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button @click="showRedeemModal = false" class="flex-1 py-3 bg-slate-100 text-slate-700 font-bold rounded-xl">Batal</button>
                    <button @click="confirmRedeem()" :disabled="isRedeeming" class="flex-1 py-3 bg-gradient-to-r from-brand-500 to-teal-500 text-white font-black rounded-xl shadow-lg disabled:opacity-60">
                        <span x-text="isRedeeming ? 'Memproses...' : 'Ya, Tukar!'"></span>
                    </button>
                </div>
            </div>
        </div>
    </template>

</div>

<style>
.line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('redeemPoints', () => ({
        rewards: [], filteredRewards: [], redemptions: [],
        stats: {}, loading: true,
        currentUser: JSON.parse(localStorage.getItem('user')) || {},
        activeCategory: 'Semua',
        categories: ['Semua', 'Voucher', 'Produk Eco', 'Benefit Digital'],
        showRedeemModal: false, selectedReward: null, isRedeeming: false,

        async init() {
            const token = localStorage.getItem('token');
            const h = { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' };
            try {
                const [rewardRes, redemptionRes, statsRes] = await Promise.all([
                    fetch('/api/redeem/rewards', { headers: h }),
                    fetch('/api/redeem/my-redemptions', { headers: h }),
                    fetch('/api/redeem/statistics', { headers: h })
                ]);
                if (rewardRes.ok) { const d = await rewardRes.json(); this.rewards = d.rewards || d.data || d || []; }
                if (redemptionRes.ok) { const d = await redemptionRes.json(); this.redemptions = d.redemptions || d.data || d || []; }
                if (statsRes.ok) { this.stats = await statsRes.json(); }
                this.filterRewards();
            } catch(e) { console.error(e); } finally { this.loading = false; }
        },

        filterRewards() {
            if (this.activeCategory === 'Semua') { this.filteredRewards = this.rewards; return; }
            this.filteredRewards = this.rewards.filter(r => r.category === this.activeCategory);
        },

        catIcon(cat) {
            const icons = { 'Semua': '🎁', 'Voucher': '🎟️', 'Produk Eco': '🌱', 'Benefit Digital': '💎' };
            return icons[cat] || '🎁';
        },

        openRedeemModal(reward) { this.selectedReward = reward; this.showRedeemModal = true; },

        async confirmRedeem() {
            this.isRedeeming = true;
            try {
                const token = localStorage.getItem('token');
                const res = await fetch('/api/redeem/rewards', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ reward_id: this.selectedReward.id })
                });
                const data = await res.json();
                if (res.ok) {
                    const newPoints = (this.currentUser.eco_points || 0) - this.selectedReward.points_required;
                    this.currentUser.eco_points = newPoints;
                    localStorage.setItem('user', JSON.stringify({ ...this.currentUser, eco_points: newPoints }));
                    window.dispatchEvent(new CustomEvent('points-updated', { detail: newPoints }));
                    Swal.fire({ icon: 'success', title: 'Berhasil Ditukar! 🎉', text: 'Reward berhasil diklaim. Cek riwayat penukaran Anda.', confirmButtonColor: '#22c55e' });
                    this.showRedeemModal = false;
                    this.init();
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: data.message || 'Penukaran tidak berhasil.', confirmButtonColor: '#22c55e' });
                }
            } catch(e) { console.error(e); } finally { this.isRedeeming = false; }
        }
    }));
});
</script>
@endsection
