@extends('layouts.dashboard')

@section('page_title', 'Profil Saya')

@section('dashboard_content')
<div x-data="profileManager()" x-init="init()" class="max-w-5xl mx-auto space-y-8">

    <!-- HEADER CARD -->
    <div class="glass-card rounded-3xl p-8 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-80 h-80 bg-brand-200 rounded-full mix-blend-multiply blur-3xl opacity-40 translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
        <div class="absolute -left-10 bottom-0 w-52 h-52 bg-teal-200 rounded-full mix-blend-multiply blur-3xl opacity-30 pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row gap-8 items-center md:items-start">

            <!-- Avatar Upload -->
            <div class="relative group shrink-0">
                <!-- Drop zone -->
                <div
                    @dragover.prevent="isDragOver = true"
                    @dragleave.prevent="isDragOver = false"
                    @drop.prevent="handleDrop($event)"
                    class="relative w-36 h-36 rounded-full"
                    :class="isDragOver ? 'ring-4 ring-brand-400 ring-offset-2 scale-105' : ''"
                >
                    <!-- Avatar display -->
                    <div class="w-36 h-36 rounded-full overflow-hidden border-4 border-white shadow-2xl bg-gradient-to-br from-brand-400 to-teal-500 flex items-center justify-center text-5xl text-white font-black">
                        <template x-if="avatarPreview">
                            <img :src="avatarPreview" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!avatarPreview && user.profile_photo">
                            <img :src="getPhotoUrl(user.profile_photo)" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!avatarPreview && !user.profile_photo">
                            <span x-text="user.name ? user.name.charAt(0).toUpperCase() : 'U'"></span>
                        </template>
                    </div>
                    <!-- Upload overlay -->
                    <div class="absolute inset-0 rounded-full bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center cursor-pointer" @click="$refs.photoInput.click()">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                        <p class="text-[10px] text-white font-bold mt-1">Ubah Foto</p>
                    </div>
                </div>

                <!-- Hidden File Input -->
                <input type="file" x-ref="photoInput" accept="image/jpeg,image/png,image/jpg,image/gif" class="hidden" @change="handlePhotoSelect($event)">

                <!-- Remove photo badge -->
                <template x-if="(avatarPreview || user.profile_photo) && !isUploading">
                    <button @click="removePhoto()" class="absolute -bottom-1 -right-1 w-8 h-8 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow-lg transition-colors" title="Hapus Foto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </template>

                <!-- Upload progress -->
                <template x-if="isUploading">
                    <div class="absolute inset-0 rounded-full bg-black/60 flex items-center justify-center">
                        <svg class="animate-spin w-8 h-8 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    </div>
                </template>

                <!-- Drag Hint -->
                <p class="text-center text-[10px] text-slate-400 font-semibold mt-2">Drag & Drop / Klik Ganti</p>
            </div>

            <!-- User Info -->
            <div class="flex-1 text-center md:text-left space-y-4 min-w-0">
                <!-- Name & Email -->
                <div>
                    <div class="flex items-center gap-3 justify-center md:justify-start flex-wrap">
                        <h2 class="text-3xl font-black text-slate-800" x-text="user.name || 'Pengguna'"></h2>
                        <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-widest"
                            :class="user.role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-brand-100 text-brand-700'"
                            x-text="user.role || 'User'"></span>
                    </div>
                    <p class="text-slate-500 font-medium mt-1" x-text="user.email || '-'"></p>
                    <template x-if="user.location">
                        <p class="text-slate-400 text-sm mt-1 flex items-center gap-1 justify-center md:justify-start">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            <span x-text="user.location"></span>
                        </p>
                    </template>
                    <template x-if="user.bio">
                        <p class="text-slate-500 text-sm mt-2 italic" x-text="'\"' + user.bio + '\"'"></p>
                    </template>
                </div>

                <!-- Badges / Stats row -->
                <div class="flex flex-wrap gap-3 justify-center md:justify-start">
                    <div class="px-4 py-2 bg-brand-50 rounded-xl border border-brand-100 flex items-center gap-2">
                        <span class="text-brand-500 text-lg">⭐</span>
                        <span class="font-black text-brand-700 text-sm" x-text="(user.eco_points || 0) + ' Eco-Points'"></span>
                    </div>
                    <div class="px-4 py-2 bg-blue-50 rounded-xl border border-blue-100 flex items-center gap-2">
                        <span class="text-blue-500 text-lg">🏅</span>
                        <span class="font-black text-blue-700 text-sm" x-text="'Level ' + (user.level || 1)"></span>
                    </div>
                    <div class="px-4 py-2 bg-teal-50 rounded-xl border border-teal-100 flex items-center gap-2">
                        <span class="text-teal-500 text-lg">♻️</span>
                        <span class="font-black text-teal-700 text-sm" x-text="(stats.totalScans || 0) + ' Total Scans'"></span>
                    </div>
                </div>

                <!-- Completion bar -->
                <div>
                    <div class="flex justify-between text-xs font-bold text-slate-500 mb-1">
                        <span>Kelengkapan Profil</span>
                        <span x-text="profileCompletion + '%'"></span>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-2">
                        <div class="bg-gradient-to-r from-brand-400 to-teal-400 h-2 rounded-full transition-all duration-700"
                            :style="'width: ' + profileCompletion + '%'"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <template x-if="successMsg">
            <div class="mt-6 relative z-10 bg-brand-50 border border-brand-200 text-brand-800 rounded-xl px-5 py-3 flex items-center gap-3 font-semibold text-sm">
                <svg class="w-5 h-5 text-brand-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span x-text="successMsg"></span>
            </div>
        </template>
        <template x-if="errorMsg">
            <div class="mt-6 relative z-10 bg-red-50 border border-red-200 text-red-800 rounded-xl px-5 py-3 flex items-center gap-3 font-semibold text-sm">
                <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span x-text="errorMsg"></span>
            </div>
        </template>
    </div>

    <!-- SUSTAINABILITY STATISTICS -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="glass-card rounded-2xl p-5 text-center">
            <p class="text-3xl font-black text-brand-600" x-text="user.eco_points || 0"></p>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Eco-Points</p>
        </div>
        <div class="glass-card rounded-2xl p-5 text-center">
            <p class="text-3xl font-black text-teal-600" x-text="stats.totalScans || 0"></p>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Total Scans</p>
        </div>
        <div class="glass-card rounded-2xl p-5 text-center">
            <p class="text-3xl font-black text-blue-600" x-text="(stats.carbonReduction || 0) + ' kg'"></p>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Carbon Saved</p>
        </div>
        <div class="glass-card rounded-2xl p-5 text-center">
            <p class="text-3xl font-black text-purple-600" x-text="user.level || 1"></p>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Level</p>
        </div>
    </div>

    <!-- ACHIEVEMENT BADGES -->
    <div class="glass-card rounded-3xl p-8">
        <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
            🏆 Achievement Badges
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
            <!-- Badge 1 -->
            <div class="text-center space-y-2"
                :class="(user.eco_points || 0) >= 10 ? 'opacity-100' : 'opacity-30 grayscale'">
                <div class="w-16 h-16 mx-auto bg-green-100 rounded-2xl flex items-center justify-center text-2xl border-2"
                    :class="(user.eco_points || 0) >= 10 ? 'border-green-400' : 'border-slate-200'">🌱</div>
                <p class="text-[10px] font-bold text-slate-600">First Scan</p>
            </div>
            <!-- Badge 2 -->
            <div class="text-center space-y-2"
                :class="(stats.totalScans || 0) >= 10 ? 'opacity-100' : 'opacity-30 grayscale'">
                <div class="w-16 h-16 mx-auto bg-blue-100 rounded-2xl flex items-center justify-center text-2xl border-2"
                    :class="(stats.totalScans || 0) >= 10 ? 'border-blue-400' : 'border-slate-200'">🔍</div>
                <p class="text-[10px] font-bold text-slate-600">10 Scans</p>
            </div>
            <!-- Badge 3 -->
            <div class="text-center space-y-2"
                :class="(user.eco_points || 0) >= 100 ? 'opacity-100' : 'opacity-30 grayscale'">
                <div class="w-16 h-16 mx-auto bg-amber-100 rounded-2xl flex items-center justify-center text-2xl border-2"
                    :class="(user.eco_points || 0) >= 100 ? 'border-amber-400' : 'border-slate-200'">⭐</div>
                <p class="text-[10px] font-bold text-slate-600">100 Points</p>
            </div>
            <!-- Badge 4 -->
            <div class="text-center space-y-2"
                :class="(user.level || 1) >= 2 ? 'opacity-100' : 'opacity-30 grayscale'">
                <div class="w-16 h-16 mx-auto bg-purple-100 rounded-2xl flex items-center justify-center text-2xl border-2"
                    :class="(user.level || 1) >= 2 ? 'border-purple-400' : 'border-slate-200'">🏅</div>
                <p class="text-[10px] font-bold text-slate-600">Level 2</p>
            </div>
            <!-- Badge 5 -->
            <div class="text-center space-y-2"
                :class="(stats.totalScans || 0) >= 50 ? 'opacity-100' : 'opacity-30 grayscale'">
                <div class="w-16 h-16 mx-auto bg-teal-100 rounded-2xl flex items-center justify-center text-2xl border-2"
                    :class="(stats.totalScans || 0) >= 50 ? 'border-teal-400' : 'border-slate-200'">♻️</div>
                <p class="text-[10px] font-bold text-slate-600">50 Scans</p>
            </div>
            <!-- Badge 6 -->
            <div class="text-center space-y-2"
                :class="(user.eco_points || 0) >= 500 ? 'opacity-100' : 'opacity-30 grayscale'">
                <div class="w-16 h-16 mx-auto bg-red-100 rounded-2xl flex items-center justify-center text-2xl border-2"
                    :class="(user.eco_points || 0) >= 500 ? 'border-red-400' : 'border-slate-200'">🔥</div>
                <p class="text-[10px] font-bold text-slate-600">Carbon Warrior</p>
            </div>
        </div>
    </div>

    <!-- EDIT PROFILE FORM -->
    <div class="glass-card rounded-3xl p-8">
        <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
            ✏️ Edit Informasi Profil
        </h3>

        <form @submit.prevent="updateProfile()" class="space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Name -->
                <div>
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
                    <input x-model="form.name" type="text" placeholder="Nama lengkap Anda" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent font-medium transition-all">
                </div>
                <!-- Email -->
                <div>
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Email</label>
                    <input x-model="form.email" type="email" placeholder="email@example.com" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent font-medium transition-all">
                </div>
            </div>

            <!-- Bio -->
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Bio / Tentang Kamu</label>
                <textarea x-model="form.bio" rows="3" placeholder="Ceritakan sedikit tentang dirimu dan komitmenmu terhadap lingkungan..." class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent font-medium transition-all resize-none"></textarea>
            </div>

            <!-- Location -->
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Lokasi / Kota</label>
                <input x-model="form.location" type="text" placeholder="Contoh: Yogyakarta, Jawa Tengah" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent font-medium transition-all">
            </div>

            <!-- Password Change -->
            <div class="border-t border-slate-100 pt-5">
                <h4 class="text-sm font-black text-slate-600 uppercase tracking-widest mb-4">Ubah Password (opsional)</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Password Baru</label>
                        <input x-model="form.password" type="password" placeholder="Min. 6 karakter" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent font-medium transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Konfirmasi Password</label>
                        <input x-model="form.password_confirmation" type="password" placeholder="Ulangi password baru" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:border-transparent font-medium transition-all">
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex justify-end pt-2">
                <button type="submit"
                    :disabled="isSaving"
                    class="px-8 py-3 bg-gradient-to-r from-brand-500 to-teal-500 text-white font-black rounded-xl hover:scale-[1.02] transition-all shadow-lg shadow-brand-500/20 disabled:opacity-60 disabled:cursor-not-allowed flex items-center gap-2">
                    <template x-if="isSaving">
                        <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    </template>
                    <template x-if="!isSaving">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </template>
                    <span x-text="isSaving ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
                </button>
            </div>
        </form>
    </div>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('profileManager', () => ({
        user: JSON.parse(localStorage.getItem('user')) || {},
        form: { name: '', email: '', bio: '', location: '', password: '', password_confirmation: '' },
        stats: { totalScans: 0, carbonReduction: 0 },
        avatarPreview: null,
        selectedFile: null,
        isDragOver: false,
        isSaving: false,
        isUploading: false,
        successMsg: '',
        errorMsg: '',

        init() {
            this.form.name = this.user.name || '';
            this.form.email = this.user.email || '';
            this.form.bio = this.user.bio || '';
            this.form.location = this.user.location || '';
            this.fetchStats();
        },

        get profileCompletion() {
            let score = 0;
            if (this.user.name) score += 20;
            if (this.user.email) score += 20;
            if (this.user.bio) score += 20;
            if (this.user.location) score += 20;
            if (this.user.profile_photo || this.avatarPreview) score += 20;
            return score;
        },

        getPhotoUrl(path) {
            if (!path) return null;
            if (path.startsWith('http')) return path;
            return '/storage/' + path;
        },

        async fetchStats() {
            try {
                const token = localStorage.getItem('token');
                const res = await fetch('/api/dashboard/statistics', {
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    this.stats.totalScans = data.total_scans || 0;
                    this.stats.carbonReduction = data.carbon_reduction || 0;
                }
            } catch(e) { console.error('Stats fetch error', e); }
        },

        handlePhotoSelect(event) {
            const file = event.target.files[0];
            if (file) this.previewAndSet(file);
        },

        handleDrop(event) {
            this.isDragOver = false;
            const file = event.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) this.previewAndSet(file);
        },

        previewAndSet(file) {
            this.selectedFile = file;
            const reader = new FileReader();
            reader.onload = (e) => { this.avatarPreview = e.target.result; };
            reader.readAsDataURL(file);
        },

        removePhoto() {
            this.avatarPreview = null;
            this.selectedFile = null;
            if (this.$refs.photoInput) this.$refs.photoInput.value = '';
            // Mark for deletion on save
            this.form._removePhoto = true;
        },

        async updateProfile() {
            this.isSaving = true;
            this.successMsg = '';
            this.errorMsg = '';

            if (this.form.password && this.form.password !== this.form.password_confirmation) {
                this.errorMsg = 'Password baru dan konfirmasi tidak cocok.';
                this.isSaving = false;
                return;
            }

            try {
                const token = localStorage.getItem('token');
                const formData = new FormData();

                if (this.form.name) formData.append('name', this.form.name);
                if (this.form.email) formData.append('email', this.form.email);
                if (this.form.bio !== undefined) formData.append('bio', this.form.bio);
                if (this.form.location !== undefined) formData.append('location', this.form.location);
                if (this.form.password) formData.append('password', this.form.password);
                if (this.selectedFile) formData.append('profile_photo', this.selectedFile);
                if (this.form._removePhoto) formData.append('remove_photo', '1');

                const res = await fetch('/api/profile/update', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' },
                    body: formData
                });

                const data = await res.json();

                if (res.ok) {
                    this.user = data.user;
                    localStorage.setItem('user', JSON.stringify(data.user));
                    window.dispatchEvent(new CustomEvent('user-updated', { detail: data.user }));
                    this.successMsg = 'Profil berhasil diperbarui!';
                    this.form.password = '';
                    this.form.password_confirmation = '';
                    this.form._removePhoto = false;
                    this.selectedFile = null;
                    this.avatarPreview = null;
                } else {
                    const errors = data.errors ? Object.values(data.errors).flat().join(', ') : (data.message || 'Terjadi kesalahan.');
                    this.errorMsg = errors;
                }
            } catch(e) {
                this.errorMsg = 'Gagal terhubung ke server.';
                console.error(e);
            } finally {
                this.isSaving = false;
                setTimeout(() => { this.successMsg = ''; this.errorMsg = ''; }, 5000);
            }
        }
    }));
});
</script>
@endsection
