@extends('layouts.app')

@section('content')
<div x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 50)" class="w-full h-screen overflow-y-auto bg-slate-50 relative scroll-smooth">
    
    <!-- Animated Background Blobs -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-emerald-200/40 rounded-full mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute top-[20%] right-[-10%] w-[50%] h-[50%] bg-brand-200/40 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
        <div class="absolute bottom-[-20%] left-[20%] w-[60%] h-[60%] bg-sky-200/30 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
    </div>

    <!-- Navbar -->
    <nav class="fixed w-full z-50 transition-all duration-500" :class="{'bg-white/80 backdrop-blur-lg shadow-sm py-4 border-b border-slate-100': scrolled, 'bg-transparent py-6': !scrolled}">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center gap-3 group cursor-pointer" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-brand-400 to-teal-500 shadow-lg shadow-brand-500/20 flex items-center justify-center p-2.5 transition-transform group-hover:scale-110">
                    <svg viewBox="0 0 24 24" fill="none" class="w-full h-full text-white" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                    </svg>
                </div>
                <span class="text-2xl font-black bg-clip-text text-transparent bg-gradient-to-r from-brand-600 to-teal-600 tracking-tight">WasteWise</span>
            </div>
            
            <div class="hidden md:flex gap-8 items-center font-bold text-slate-600">
                <a href="#about" class="hover:text-brand-600 transition-colors">Tentang Kami</a>
                <a href="#features" class="hover:text-brand-600 transition-colors">Fitur</a>
                <a href="#infographic" class="hover:text-brand-600 transition-colors">Alur Daur Ulang</a>
                <a href="#showcase" class="hover:text-brand-600 transition-colors">Kategori</a>
                <a href="/login" class="px-5 py-2 hover:bg-slate-100 rounded-full transition-colors">Log In</a>
                <a href="/register" class="px-6 py-2.5 bg-slate-900 text-white rounded-full hover:bg-brand-600 shadow-lg hover:shadow-xl transition-all hover:-translate-y-0.5">Mulai Kontribusi</a>
            </div>
        </div>
    </nav>

    <!-- 1. HERO SECTION -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 px-6 z-10 overflow-hidden">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <!-- Hero Text -->
            <div class="space-y-8 relative z-20">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-50 border border-brand-100 text-brand-700 font-bold text-sm shadow-sm animate-pulse-slow">
                    <span class="w-2 h-2 rounded-full bg-brand-500 animate-ping"></span>
                    Smart Waste Management for Better Future
                </div>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-900 leading-[1.15] tracking-tight">
                    Kelola sampah lebih<br>
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-brand-500 to-teal-500">cerdas dan modern.</span>
                </h1>
                
                <p class="text-lg text-slate-600 font-medium leading-relaxed max-w-lg">
                    Platform sustainability untuk masyarakat modern. Identifikasi sampah dengan teknologi AI, salurkan ke mitra daur ulang, kurangi jejak karbon, dan dapatkan eco rewards secara instan.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <a href="/register" class="px-8 py-4 bg-gradient-to-r from-brand-500 to-teal-500 text-white font-black rounded-2xl hover:scale-105 transition-all shadow-[0_0_40px_rgba(34,197,94,0.4)] flex justify-center items-center gap-2">
                        Mulai kontribusi lingkunganmu hari ini
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
                
                <div class="pt-8 flex items-center gap-6 text-sm font-bold text-slate-500 border-t border-slate-200">
                    <div class="flex -space-x-3">
                        <img class="w-10 h-10 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=11" alt="User">
                        <img class="w-10 h-10 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=12" alt="User">
                        <img class="w-10 h-10 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=13" alt="User">
                        <div class="w-10 h-10 rounded-full border-2 border-white bg-slate-100 flex items-center justify-center text-xs">+12k</div>
                    </div>
                    <p>Track your eco impact secara realtime bersama 12.000+ Eco-Warriors</p>
                </div>
            </div>

            <!-- Hero AI Visual -->
            <div class="relative z-10 perspective-1000">
                <div class="relative rounded-[2.5rem] bg-slate-900 border-[8px] border-white shadow-2xl overflow-hidden transform rotate-y-[-8deg] rotate-x-[4deg] hover:rotate-y-0 hover:rotate-x-0 transition-transform duration-700 ease-out">
                    <img src="https://images.unsplash.com/photo-1605600611200-1a2b8824abc4?w=1000&q=80" class="w-full h-[450px] object-cover opacity-80" alt="Recycling App">
                    
                    <!-- Fake UI Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>
                    
                    <!-- AI Bounding Box Overlay -->
                    <div class="absolute top-1/4 left-1/3 w-40 h-48 border-4 border-brand-400 rounded-2xl bg-brand-400/20 shadow-[0_0_30px_rgba(52,211,153,0.4)] flex items-end">
                        <div class="bg-brand-500 text-white text-[11px] font-black px-2.5 py-1 rounded-br-lg rounded-tl-lg flex items-center gap-1.5">
                            <span>Botol Plastik (PET)</span>
                            <span class="bg-white/20 px-1 rounded text-[9px]">98.7%</span>
                        </div>
                    </div>
                    
                    <div class="absolute bottom-8 left-8 right-8 bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 flex justify-between items-center text-white">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-brand-500 rounded-full flex items-center justify-center shadow-lg">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-300">Scan Berhasil Disimpan</p>
                                <p class="text-sm font-black">+10 Poin & -0.5 kg Carbon</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </section>

    <!-- 2. ENVIRONMENTAL IMPACT STATISTICS -->
    <section class="py-16 bg-slate-900 relative z-20">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 divide-y md:divide-y-0 md:divide-x divide-slate-800">
            <div class="text-center px-4 pt-4 md:pt-0">
                <p class="text-5xl font-black text-brand-400 mb-2">1,540,890</p>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Sampah Teridentifikasi</p>
            </div>
            <div class="text-center px-4 pt-4 md:pt-0">
                <p class="text-5xl font-black text-teal-400 mb-2">489,120 kg</p>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Emisi Karbon Tereduksi</p>
            </div>
            <div class="text-center px-4 pt-4 md:pt-0">
                <p class="text-5xl font-black text-blue-400 mb-2">15,480</p>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Masyarakat Berpartisipasi</p>
            </div>
            <div class="text-center px-4 pt-4 md:pt-0">
                <p class="text-5xl font-black text-purple-400 mb-2">Rp 2.4 Miliar</p>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Nilai Ekonomi Circular</p>
            </div>
        </div>
    </section>

    <!-- 3. SUSTAINABILITY MISSION SECTION ("Kenapa WasteWise penting?") -->
    <section id="about" class="py-24 bg-white relative z-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                <div class="space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">
                        Our Vision
                    </div>
                    <h2 class="text-4xl font-black text-slate-900 leading-tight">
                        Kenapa WasteWise penting untuk masa depan kota kita?
                    </h2>
                    <p class="text-slate-600 font-medium leading-relaxed">
                        Tiap hari, jutaan ton sampah menumpuk di TPA tanpa pemilahan yang benar. WasteWise lahir sebagai jawaban atas krisis manajemen limbah dengan memberdayakan teknologi computer vision. Kami membantu Anda memilah sampah secara tepat guna, menghubungkan langsung ke mitra industri, dan menciptakan kemandirian sirkular.
                    </p>
                    
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-100 text-brand-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800">Dampak nyata recycling terhadap lingkungan</h4>
                                <p class="text-slate-500 text-sm">Dengan mendaur ulang kertas, plastik, dan kaca, kita dapat mengurangi ekstraksi sumber daya alam hingga 70% dan menekan emisi CO₂ secara signifikan.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800">Bagaimana teknologi membantu pengelolaan sampah?</h4>
                                <p class="text-slate-500 text-sm">Kamera AI kami mengotomatisasi pengenalan material secara instan, menyajikan status daur ulang serta rekomendasi pengelolaan yang terarah secara ilmiah.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Graphic/Visual container -->
                <div class="relative bg-gradient-to-br from-slate-100 to-slate-200/50 rounded-3xl p-8 border border-slate-200 shadow-sm flex flex-col justify-between aspect-square md:aspect-video lg:aspect-square">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-bold text-slate-500">Live Carbon Tracking</span>
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">-40.2% CO₂</span>
                    </div>
                    
                    <!-- Dynamic Graphic Mock -->
                    <div class="my-auto py-6 flex justify-center items-center">
                        <div class="relative">
                            <div class="w-48 h-48 rounded-full border-[10px] border-slate-200 flex items-center justify-center">
                                <div class="text-center">
                                    <p class="text-3xl font-black text-slate-800">85%</p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Recycle Rate</p>
                                </div>
                            </div>
                            <!-- Active Arc overlay -->
                            <div class="absolute inset-0 w-48 h-48 rounded-full border-[10px] border-emerald-500 border-b-transparent border-r-transparent animate-spin-slow"></div>
                        </div>
                    </div>

                    <div class="bg-white/80 backdrop-blur border border-slate-100 rounded-2xl p-4 flex justify-between items-center">
                        <span class="text-sm font-semibold text-slate-700">"Your small action creates big environmental impact"</span>
                        <a href="/register" class="w-9 h-9 bg-brand-500 hover:bg-brand-600 rounded-full flex items-center justify-center text-white transition-colors">➔</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 4. ECO CONTRIBUTION VISUALIZATION -->
    <section class="py-16 bg-slate-50 border-y border-slate-100 relative z-10">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center shrink-0">
                    🌱
                </div>
                <div>
                    <h4 class="font-bold text-slate-800">1 Scan Sampah Plastik</h4>
                    <p class="text-xs text-slate-500">Sama dengan menyelamatkan biota laut dari mikroplastik yang merusak ekosistem air.</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center shrink-0">
                    💧
                </div>
                <div>
                    <h4 class="font-bold text-slate-800">10 kg Kertas Didaur Ulang</h4>
                    <p class="text-xs text-slate-500">Menghemat 200 liter air tanah bersih serta menyelamatkan 1 pohon dari penebangan liar.</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center shrink-0">
                    ⚡
                </div>
                <div>
                    <h4 class="font-bold text-slate-800">1 Kaleng Logam Didaur Ulang</h4>
                    <p class="text-xs text-slate-500">Mengurangi konsumsi listrik hingga 95% dibandingkan dengan peleburan bijih mentah.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. FEATURE SHOWCASE -->
    <section id="features" class="py-24 bg-white relative z-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-20">
                <h2 class="text-brand-600 font-bold tracking-widest uppercase mb-3 text-sm">Dashboard Terintegrasi</h2>
                <h3 class="text-4xl font-black text-slate-900 mb-4">Fitur Utama Platform</h3>
                <p class="text-slate-500 font-medium">Alat terlengkap yang memudahkan pengelolaan sampah harian menjadi insentif bernilai guna tinggi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- AI Scanner -->
                <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100 hover:shadow-xl hover:-translate-y-2 transition-all group">
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center text-brand-600 mb-6 group-hover:scale-110 group-hover:bg-brand-500 group-hover:text-white transition-all">
                        📷
                    </div>
                    <h4 class="text-xl font-black text-slate-900 mb-3">Smart Waste Scanner</h4>
                    <p class="text-slate-600 leading-relaxed text-sm font-medium">Identifikasi sampah berbasis Computer Vision real-time. Tunjukkan objek dan ketahui jenis materialnya secara instan.</p>
                </div>
                
                <!-- Waste Exchange -->
                <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100 hover:shadow-xl hover:-translate-y-2 transition-all group">
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center text-teal-600 mb-6 group-hover:scale-110 group-hover:bg-teal-500 group-hover:text-white transition-all">
                        ♻️
                    </div>
                    <h4 class="text-xl font-black text-slate-900 mb-3">Waste Exchange</h4>
                    <p class="text-slate-600 leading-relaxed text-sm font-medium">Digital Circular Economy Hub. Jual bahan baku daur ulang Anda langsung ke UMKM, pabrik industri, maupun bank sampah terdekat.</p>
                </div>

                <!-- Eco Marketplace -->
                <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100 hover:shadow-xl hover:-translate-y-2 transition-all group">
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center text-sky-600 mb-6 group-hover:scale-110 group-hover:bg-sky-500 group-hover:text-white transition-all">
                        🛍️
                    </div>
                    <h4 class="text-xl font-black text-slate-900 mb-3">Eco Marketplace</h4>
                    <p class="text-slate-600 leading-relaxed text-sm font-medium">Pusat penjualan barang olahan sampah dan gaya hidup ramah lingkungan seperti tas daur ulang, tumbler, straw stainless, dll.</p>
                </div>

                <!-- Eco Redemption -->
                <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100 hover:shadow-xl hover:-translate-y-2 transition-all group">
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center text-purple-600 mb-6 group-hover:scale-110 group-hover:bg-purple-500 group-hover:text-white transition-all">
                        🎁
                    </div>
                    <h4 class="text-xl font-black text-slate-900 mb-3">Redeem Poin</h4>
                    <p class="text-slate-600 leading-relaxed text-sm font-medium">Kumpulkan Poin dari scan harian, pickups, atau transaksi bahan baku daur ulang, lalu tukarkan dengan voucher belanja & produk menarik.</p>
                </div>

                <!-- Pickups -->
                <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100 hover:shadow-xl hover:-translate-y-2 transition-all group">
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center text-amber-600 mb-6 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-white transition-all">
                        🚚
                    </div>
                    <h4 class="text-xl font-black text-slate-900 mb-3">Request Penjemputan</h4>
                    <p class="text-slate-600 leading-relaxed text-sm font-medium">Malas mengantarkan sampah? Request penjemputan sampah dari rumah Anda langsung ke bank sampah yang bermitra.</p>
                </div>

                <!-- Education -->
                <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100 hover:shadow-xl hover:-translate-y-2 transition-all group">
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center text-red-600 mb-6 group-hover:scale-110 group-hover:bg-red-500 group-hover:text-white transition-all">
                        📖
                    </div>
                    <h4 class="text-xl font-black text-slate-900 mb-3">Edukasi Artikel</h4>
                    <p class="text-slate-600 leading-relaxed text-sm font-medium">Akses beragam panduan, artikel riset tentang lingkungan, tip gaya hidup nol sampah (zero-waste), dan wawasan hijau.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. ANIMATED INFOGRAPHIC (TRASH FLOW TO REWARD) -->
    <section id="infographic" class="py-24 bg-slate-900 text-white relative z-20 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-slate-800/80 via-slate-950 to-slate-950 z-0"></div>
        
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-20">
                <h2 class="text-teal-400 font-bold tracking-widest uppercase mb-3 text-sm">Alur Kerja Sistem</h2>
                <h3 class="text-4xl font-black text-white mb-4">Bagaimana Kami Membantu?</h3>
                <p class="text-slate-400 font-medium">Simulasi interaktif dari botol sampah rumahan hingga diubah menjadi nilai ekonomi baru.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                <!-- Step 1 -->
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl text-center relative hover:scale-105 transition-all">
                    <div class="w-16 h-16 bg-brand-500 rounded-full mx-auto flex items-center justify-center text-2xl font-black mb-4">1</div>
                    <h4 class="font-bold text-lg mb-2">Scan & Identifikasi</h4>
                    <p class="text-slate-400 text-xs">Pindai menggunakan Smart Waste Scanner untuk mendeteksi kategori plastik, kertas, organik dll.</p>
                </div>
                
                <!-- Step 2 -->
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl text-center relative hover:scale-105 transition-all">
                    <div class="w-16 h-16 bg-teal-500 rounded-full mx-auto flex items-center justify-center text-2xl font-black mb-4">2</div>
                    <h4 class="font-bold text-lg mb-2">Pilih Metode Penyaluran</h4>
                    <p class="text-slate-400 text-xs">Pilih untuk mengantar sampah ke bank sampah terdekat, request pickup, atau list di Waste Exchange.</p>
                </div>

                <!-- Step 3 -->
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl text-center relative hover:scale-105 transition-all">
                    <div class="w-16 h-16 bg-sky-500 rounded-full mx-auto flex items-center justify-center text-2xl font-black mb-4">3</div>
                    <h4 class="font-bold text-lg mb-2">Klaim Poin / Uang Tunai</h4>
                    <p class="text-slate-400 text-xs">Ketika sampah diverifikasi oleh mitra, Anda berhak menerima Eco-Points saldo digital langsung.</p>
                </div>

                <!-- Step 4 -->
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl text-center relative hover:scale-105 transition-all">
                    <div class="w-16 h-16 bg-purple-500 rounded-full mx-auto flex items-center justify-center text-2xl font-black mb-4">4</div>
                    <h4 class="font-bold text-lg mb-2">Circular Loop</h4>
                    <p class="text-slate-400 text-xs">Tukarkan poin dengan voucher belanja, atau gunakan saldo untuk membeli barang daur ulang di marketplace.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. ANALYTICS PREVIEW -->
    <section class="py-24 bg-white relative z-10">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <div class="space-y-6">
                <h2 class="text-4xl font-black text-slate-900 leading-tight">Advanced Dashboard Preview</h2>
                <p class="text-slate-600 font-medium">
                    Setiap aksi kecil Anda dalam memilah sampah terekam dalam analytics panel yang canggih. Dapatkan visualisasi pengurangan karbon di halaman profile dashboard Anda secara personal.
                </p>
                
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-brand-50/50 p-5 rounded-2xl border border-brand-100/50 text-slate-800">
                        <p class="text-3xl font-black text-brand-600">99.2%</p>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mt-1">Akurasi Deteksi CNN</p>
                    </div>
                    <div class="bg-teal-50/50 p-5 rounded-2xl border border-teal-100/50 text-slate-800">
                        <p class="text-3xl font-black text-teal-600">24/7</p>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mt-1">Status Realtime Sync</p>
                    </div>
                </div>
            </div>

            <!-- Fake Chart Card preview -->
            <div class="bg-slate-900 rounded-3xl p-6 shadow-2xl border border-slate-800 text-white space-y-6">
                <div class="flex justify-between items-center border-b border-slate-800 pb-4">
                    <div>
                        <h4 class="font-bold text-sm text-slate-400">Carbon Saved Estimator</h4>
                        <p class="text-2xl font-black text-white">124.5 kg CO₂</p>
                    </div>
                    <span class="text-xs font-bold bg-brand-500/20 text-brand-400 px-3 py-1 rounded-full">Bulanan</span>
                </div>
                <!-- Mock Chart graphics -->
                <div class="h-44 flex items-end gap-3 pt-6">
                    <div class="w-full bg-slate-800 rounded-t-lg transition-all hover:bg-brand-500 duration-300" style="height: 35%"></div>
                    <div class="w-full bg-slate-800 rounded-t-lg transition-all hover:bg-brand-500 duration-300" style="height: 50%"></div>
                    <div class="w-full bg-slate-800 rounded-t-lg transition-all hover:bg-brand-500 duration-300" style="height: 40%"></div>
                    <div class="w-full bg-slate-800 rounded-t-lg transition-all hover:bg-brand-500 duration-300" style="height: 65%"></div>
                    <div class="w-full bg-slate-800 rounded-t-lg transition-all hover:bg-brand-500 duration-300" style="height: 55%"></div>
                    <div class="w-full bg-slate-800 rounded-t-lg transition-all hover:bg-brand-500 duration-300" style="height: 80%"></div>
                    <div class="w-full bg-brand-500 rounded-t-lg" style="height: 95%"></div>
                </div>
                <div class="flex justify-between text-[10px] font-bold text-slate-500 px-1">
                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                </div>
            </div>
            
        </div>
    </section>

    <!-- 8. WASTE CLASSIFICATION SHOWCASE -->
    <section id="showcase" class="py-24 bg-slate-50 relative z-10 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-brand-600 font-bold tracking-widest uppercase mb-3 text-sm">Klasifikasi Sampah</h2>
                <h3 class="text-4xl font-black text-slate-900 mb-4">6 Kategori Utama</h3>
                <p class="text-slate-500 font-medium">Jenis sampah rumah tangga yang dapat diidentifikasi dan ditransaksikan di platform kami.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                <!-- Organik -->
                <div class="bg-white rounded-3xl p-6 border border-slate-150 shadow-sm text-center space-y-4 hover:shadow-md transition-shadow">
                    <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center text-2xl mx-auto">🍎</div>
                    <h4 class="font-bold text-slate-800">Organik</h4>
                    <p class="text-[10px] text-slate-400 font-semibold leading-relaxed">Sisa makanan, daun, sayur yang bisa dijadikan pupuk kompos.</p>
                </div>
                <!-- Plastik -->
                <div class="bg-white rounded-3xl p-6 border border-slate-150 shadow-sm text-center space-y-4 hover:shadow-md transition-shadow">
                    <div class="w-14 h-14 bg-sky-100 rounded-2xl flex items-center justify-center text-2xl mx-auto">🥤</div>
                    <h4 class="font-bold text-slate-800">Plastik</h4>
                    <p class="text-[10px] text-slate-400 font-semibold leading-relaxed">Botol plastik kemasan, cup minuman, wadah plastik mika.</p>
                </div>
                <!-- Kertas -->
                <div class="bg-white rounded-3xl p-6 border border-slate-150 shadow-sm text-center space-y-4 hover:shadow-md transition-shadow">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-2xl mx-auto">📦</div>
                    <h4 class="font-bold text-slate-800">Kertas</h4>
                    <p class="text-[10px] text-slate-400 font-semibold leading-relaxed">Kardus tebal bergelombang, koran lama, majalah bekas.</p>
                </div>
                <!-- Logam -->
                <div class="bg-white rounded-3xl p-6 border border-slate-150 shadow-sm text-center space-y-4 hover:shadow-md transition-shadow">
                    <div class="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center text-2xl mx-auto">🥫</div>
                    <h4 class="font-bold text-slate-800">Logam</h4>
                    <p class="text-[10px] text-slate-400 font-semibold leading-relaxed">Kaleng minuman aluminium, sendok-garpu besi tua.</p>
                </div>
                <!-- Kaca -->
                <div class="bg-white rounded-3xl p-6 border border-slate-150 shadow-sm text-center space-y-4 hover:shadow-md transition-shadow">
                    <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center text-2xl mx-auto">🍾</div>
                    <h4 class="font-bold text-slate-800">Kaca</h4>
                    <p class="text-[10px] text-slate-400 font-semibold leading-relaxed">Botol beling kaca, stoples makanan, gelas pecah.</p>
                </div>
                <!-- Elektronik -->
                <div class="bg-white rounded-3xl p-6 border border-slate-150 shadow-sm text-center space-y-4 hover:shadow-md transition-shadow">
                    <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center text-2xl mx-auto">🔌</div>
                    <h4 class="font-bold text-slate-800">Elektronik</h4>
                    <p class="text-[10px] text-slate-400 font-semibold leading-relaxed">Laptop bekas, handphone mati, kabel, perangkat elektronik.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. TESTIMONIAL CARD -->
    <section class="py-24 bg-white relative z-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-brand-600 font-bold tracking-widest uppercase mb-3 text-sm">Opini Pengguna</h2>
                <h3 class="text-4xl font-black text-slate-900 mb-4">Apa Kata Eco-Warriors?</h3>
                <p class="text-slate-500 font-medium">Ribuan orang terbantu menata lingkungan sekaligus mendapat benefits menarik.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100 relative">
                    <div class="text-2xl text-slate-300 absolute top-4 left-4">“</div>
                    <p class="text-slate-600 text-sm font-medium leading-relaxed relative z-10 mb-6 italic">
                        "Smart Scanner sangat menolong memisahkan jenis sampah plastik dan kaleng logam di rumah. Poinnya saya kumpulkan dan tukar dengan voucher GrabFood tiap akhir bulan!"
                    </p>
                    <div class="flex items-center gap-3">
                        <img class="w-10 h-10 rounded-full border" src="https://i.pravatar.cc/100?img=33" alt="Avatar">
                        <div>
                            <h5 class="font-bold text-slate-800 text-sm">Aisyah Putri</h5>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Eco Warrior Lvl 2</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100 relative">
                    <div class="text-2xl text-slate-300 absolute top-4 left-4">“</div>
                    <p class="text-slate-600 text-sm font-medium leading-relaxed relative z-10 mb-6 italic">
                        "Melalui fitur Waste Exchange, kami sebagai pengrajin UMKM lokal dapat dengan mudah mencari supply bahan kardus kering dari warga sekitar. Hubungan circular yang luar biasa."
                    </p>
                    <div class="flex items-center gap-3">
                        <img class="w-10 h-10 rounded-full border" src="https://i.pravatar.cc/100?img=47" alt="Avatar">
                        <div>
                            <h5 class="font-bold text-slate-800 text-sm">Rian Wicaksono</h5>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">UMKM Kreasi Kardus</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100 relative">
                    <div class="text-2xl text-slate-300 absolute top-4 left-4">“</div>
                    <p class="text-slate-600 text-sm font-medium leading-relaxed relative z-10 mb-6 italic">
                        "Tidak menyangka mendaur ulang sampah bisa semudah ini. WasteWise mengubah perspektif saya mengenai limbah rumah tangga. Benar-benar platform masa depan."
                    </p>
                    <div class="flex items-center gap-3">
                        <img class="w-10 h-10 rounded-full border" src="https://i.pravatar.cc/100?img=52" alt="Avatar">
                        <div>
                            <h5 class="font-bold text-slate-800 text-sm">Maya Lestari</h5>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Pencinta Lingkungan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. CTA SECTION -->
    <section class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 to-brand-950 z-0"></div>
        <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-brand-500/10 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/3"></div>
        
        <div class="max-w-4xl mx-auto px-6 relative z-10 text-center text-white space-y-8">
            <h2 class="text-4xl md:text-5xl font-black">Mulai kontribusi lingkunganmu hari ini</h2>
            <p class="text-lg text-brand-100 font-medium max-w-2xl mx-auto">
                Track your eco impact secara realtime. Hubungkan sampah harian Anda dengan siklus sirkular ekonomi terpadu. Bergabung sekarang, gratis 100%.
            </p>
            
            <div>
                <a href="/register" class="inline-flex justify-center items-center gap-2 px-10 py-4.5 bg-white text-brand-900 font-black text-lg rounded-2xl hover:scale-105 transition-all shadow-[0_0_40px_rgba(255,255,255,0.2)]">
                    Gabung Eco-Movement
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
            
            <p class="text-xs text-slate-400 font-medium">Sistem berjalan langsung di browser perangkat Anda tanpa harus download aplikasi tambahan.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 py-12">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-400 to-teal-500 flex items-center justify-center p-1.5">
                    <svg viewBox="0 0 24 24" fill="none" class="w-full h-full text-white" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                    </svg>
                </div>
                <span class="text-xl font-black text-slate-800">WasteWise</span>
            </div>
            <p class="text-slate-500 font-medium text-sm">© 2026 WasteWise Technologies. Smart Environment Circular Platform.</p>
        </div>
    </footer>
</div>

<style>
@keyframes blob {
    0% { transform: translate(0px, 0px) scale(1); }
    33% { transform: translate(30px, -50px) scale(1.08); }
    66% { transform: translate(-20px, 20px) scale(0.92); }
    100% { transform: translate(0px, 0px) scale(1); }
}
.animate-blob {
    animation: blob 8s infinite;
}
.animation-delay-2000 {
    animation-delay: 2s;
}
.animation-delay-4000 {
    animation-delay: 4s;
}
.perspective-1000 {
    perspective: 1000px;
}
.animate-pulse-slow {
    animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
.animate-spin-slow {
    animation: spin 10s linear infinite;
}
</style>
@endsection
