<div>
    <!-- Hero Slider Section -->
    <section class="relative bg-brand-dark overflow-hidden" x-data="{ activeSlide: 1, slides: [1, 2, 3] }">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-brand-dark opacity-60 z-10"></div>

        <!-- Placeholder Images -->
        <div class="relative h-[500px] md:h-[600px] w-full bg-cover bg-center transition-all duration-700 ease-in-out"
            style="background-image: url('https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=2070&auto=format&fit=crop');">
        </div>

        <div class="absolute inset-0 z-20 flex items-center justify-center text-center">
            <div class="max-w-4xl px-4 sm:px-6 lg:px-8 mt-16 md:mt-24">
                <span class="inline-block py-1 px-3 rounded-full bg-brand/80 text-white text-sm font-semibold tracking-wider mb-4 border border-brand-light/30">SELAMAT DATANG DI</span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6 drop-shadow-lg">
                    Madrasah Tsanawiyah <br class="hidden md:block" /> Negeri 1 Lahat
                </h1>
                <p class="text-lg md:text-xl text-gray-200 mb-10 max-w-2xl mx-auto drop-shadow-md font-light">
                    Membentuk generasi Islami yang cerdas, berakhlak mulia, dan berprestasi.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="/ppdb/daftar" class="btn-primary text-lg">Informasi PPDB</a>
                    <a href="#" class="btn-outline bg-white/10 border-white text-white hover:bg-white hover:text-brand-dark text-lg">Jelajahi Profil</a>
                </div>
            </div>
        </div>

        <!-- Slider Controls -->
        <div class="absolute bottom-6 left-0 right-0 z-30 flex justify-center gap-2">
            <template x-for="slide in slides" :key="slide">
                <button @click="activeSlide = slide"
                    :class="{'bg-accent w-8': activeSlide === slide, 'bg-white/50 w-3': activeSlide !== slide}"
                    class="h-2 rounded-full transition-all duration-300"></button>
            </template>
        </div>
        <button class="absolute left-4 sm:left-10 top-1/2 -translate-y-1/2 z-30 w-12 h-12 rounded-full bg-black/30 text-white flex items-center justify-center hover:bg-brand/80 transition backdrop-blur-sm border border-white/20">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>
        <button class="absolute right-4 sm:right-10 top-1/2 -translate-y-1/2 z-30 w-12 h-12 rounded-full bg-black/30 text-white flex items-center justify-center hover:bg-brand/80 transition backdrop-blur-sm border border-white/20">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>
    </section>

    <!-- Stats Section -->
    <section class="py-12 bg-white relative z-40 -mt-16 sm:-mt-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto rounded-tl-3xl rounded-tr-3xl shadow-xl border-t-4 border-accent">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 divide-y md:divide-y-0 md:divide-x divide-gray-100">
            <div class="text-center md:pt-0 pt-4 first:pt-0 flex flex-col items-center group cursor-pointer">
                <div class="w-16 h-16 rounded-full bg-brand/10 text-brand flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15"></path>
                    </svg>
                </div>
                <h3 class="text-4xl font-extrabold text-brand-dark mb-1">50++</h3>
                <p class="text-gray-500 font-medium uppercase tracking-wide text-sm">Guru Pengajar</p>
            </div>
            <div class="text-center pt-8 md:pt-0 flex flex-col items-center group cursor-pointer">
                <div class="w-16 h-16 rounded-full bg-brand/10 text-brand flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <h3 class="text-4xl font-extrabold text-brand-dark mb-1">30++</h3>
                <p class="text-gray-500 font-medium uppercase tracking-wide text-sm">Staff & Karyawan</p>
            </div>
            <div class="text-center pt-8 md:pt-0 flex flex-col items-center group cursor-pointer">
                <div class="w-16 h-16 rounded-full bg-brand/10 text-brand flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h3 class="text-4xl font-extrabold text-brand-dark mb-1">810++</h3>
                <p class="text-gray-500 font-medium uppercase tracking-wide text-sm">Siswa Aktif</p>
            </div>
        </div>
    </section>

    <!-- Sambutan Section -->
    <section class="py-20 bg-gray-50 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-brand/5 rounded-full blur-3xl -mr-20 -mt-20"></div>
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
                <div class="w-full lg:w-1/2 relative group">
                    <div class="absolute inset-0 bg-brand rounded-3xl transform rotate-3 scale-[1.03] opacity-20 group-hover:rotate-0 group-hover:scale-105 transition-all duration-500"></div>
                    <div class="relative rounded-3xl overflow-hidden aspect-[4/5] sm:aspect-video lg:aspect-[4/5] shadow-2xl">
                        <!-- Headmaster Photo Placeholder -->
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=1976&auto=format&fit=crop" alt="Kepala Madrasah" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="absolute bottom-6 -right-6 md:-right-10 bg-white p-6 rounded-2xl shadow-xl max-w-xs border-l-4 border-accent hidden sm:block">
                        <h4 class="font-bold text-gray-800 text-lg">Onasi Kamilah, S.Pd., M.M</h4>
                        <p class="text-brand font-medium text-sm">Kepala Madrasah</p>
                    </div>
                </div>
                <div class="w-full lg:w-1/2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand/10 text-brand font-semibold text-sm mb-6">
                        <span class="w-2 h-2 rounded-full bg-brand"></span>
                        SAMBUTAN KEPALA MADRASAH
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6 leading-tight">
                        Selamat Datang di Website <br /> <span class="text-brand">MTsN 1 Lahat</span>
                    </h2>
                    <div class="space-y-4 text-gray-600 mb-8 max-w-xl text-lg relative">
                        <svg class="absolute -top-6 -left-8 w-16 h-16 text-gray-200 opacity-50" fill="currentColor" viewBox="0 0 32 32">
                            <path d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z" />
                        </svg>
                        <p class="relative z-10 italic">
                            Assalamu'alaikum Warahmatullahi Wabarakatuh.
                        </p>
                        <p class="relative z-10">
                            Sebagai lembaga pendidikan yang berlandaskan nilai-nilai keislaman, MTsN 1 Lahat berkomitmen untuk memberikan pendidikan yang berkualitas.
                            Tidak hanya dalam bidang akademik tetapi juga dalam pembinaan karakter, kedisiplinan, serta penguatan nilai-nilai keagamaan.
                        </p>
                        <p class="relative z-10">
                            Kami berupaya menciptakan lingkungan belajar yang kondusif, inovatif, dan inspiratif bagi seluruh peserta didik agar mereka dapat berkembang secara optimal sesuai dengan potensi yang dimiliki.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3 mb-8">
                        <span class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 shadow-sm flex items-center gap-2"><svg class="w-4 h-4 text-brand" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg> Generasi Islami</span>
                        <span class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 shadow-sm flex items-center gap-2"><svg class="w-4 h-4 text-brand" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg> Cerdas</span>
                        <span class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 shadow-sm flex items-center gap-2"><svg class="w-4 h-4 text-brand" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg> Berakhlak Mulia</span>
                    </div>
                    <!-- Mobile view Headmaster name -->
                    <div class="sm:hidden block p-4 bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
                        <h4 class="font-bold text-gray-800 text-base">Onasi Kamilah, S.Pd., M.M</h4>
                        <p class="text-brand font-medium text-sm">Kepala Madrasah</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pengumuman Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand/10 text-brand font-semibold text-sm mb-4">
                        <span class="w-2 h-2 rounded-full bg-brand"></span>
                        INFO TERKINI
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800">
                        Pengumuman Madrasah
                    </h2>
                </div>
                <a href="#" class="group hidden md:flex items-center gap-2 text-brand font-semibold hover:text-brand-dark transition-colors">
                    Lihat Semua
                    <span class="w-8 h-8 rounded-full bg-brand/10 flex items-center justify-center group-hover:bg-brand group-hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </span>
                </a>
            </div>

            <!-- Grid Layout matching design -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <!-- Pengumuman 1 -->
                <div class="group cursor-pointer rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300">
                    <div class="aspect-[16/9] w-full relative overflow-hidden bg-gray-200">
                        <!-- Using solid color or pattern placeholder for graphic announcements -->
                        <div class="absolute inset-0 bg-gradient-to-br from-red-500 to-red-700 flex flex-col items-center justify-center text-white p-6 text-center transform group-hover:scale-105 transition-transform duration-500">
                            <h3 class="text-3xl md:text-4xl font-black italic mb-2 tracking-tight line-clamp-2">AYO...<br />BAYAR PAJAK</h3>
                            <p class="text-sm md:text-base font-medium opacity-90 max-w-sm">Dukung Pembangunan Negeri dengan Taat Membayar Pajak</p>
                        </div>
                    </div>
                </div>
                <!-- Pengumuman 2 -->
                <div class="group cursor-pointer rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300">
                    <div class="aspect-[16/9] w-full relative overflow-hidden bg-gray-200">
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-700 to-indigo-900 flex flex-col items-center justify-center text-white p-6 text-center transform group-hover:scale-105 transition-transform duration-500">
                            <h3 class="text-3xl md:text-4xl font-black mb-2 tracking-tight">HARI BATIK<br />NASIONAL</h3>
                            <p class="text-sm md:text-base font-medium opacity-90">Senin, 02 Oktober</p>
                        </div>
                    </div>
                </div>
                <!-- Pengumuman 3 -->
                <div class="group cursor-pointer rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300">
                    <div class="aspect-[16/9] w-full relative overflow-hidden bg-gray-200">
                        <div class="absolute inset-0 bg-gradient-to-br from-green-600 to-brand-dark flex flex-col items-center justify-center text-white p-6 text-center transform group-hover:scale-105 transition-transform duration-500">
                            <h3 class="text-2xl font-bold mb-2">Selamat Atas Juara Lomba Video Konten</h3>
                            <p class="text-sm opacity-90">Prestasi Siswa MTsN 1 Lahat di kancah Kabupaten</p>
                        </div>
                    </div>
                </div>
                <!-- Pengumuman 4 -->
                <div class="group cursor-pointer rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300">
                    <div class="aspect-[16/9] w-full relative overflow-hidden bg-gray-200">
                        <div class="absolute inset-0 bg-gradient-to-br from-orange-400 to-red-500 flex flex-col items-center justify-center text-white p-6 text-center transform group-hover:scale-105 transition-transform duration-500">
                            <h3 class="text-3xl font-black mb-2">GELAR KARYA P5</h3>
                            <p class="text-lg font-bold">SUARA DEMOKRASI</p>
                            <p class="text-sm opacity-90 mt-2">27 September 2024</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 md:hidden flex justify-center">
                <a href="#" class="btn-outline">Lihat Semua Pengumuman</a>
            </div>
        </div>
    </section>

    <!-- Guru & Staff Section -->
    <section class="py-20 bg-gray-50 border-t border-gray-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand/10 text-brand font-semibold text-sm mb-4">
                        <span class="w-2 h-2 rounded-full bg-brand"></span>
                        TIM KAMI
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800">
                        Guru dan Staff
                    </h2>
                </div>
                <a href="#" class="group hidden md:flex items-center gap-2 text-brand font-semibold hover:text-brand-dark transition-colors">
                    Lihat Semua
                    <span class="w-8 h-8 rounded-full bg-brand/10 flex items-center justify-center group-hover:bg-brand group-hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                <!-- Teacher Card 1 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group">
                    <div class="aspect-[3/4] overflow-hidden relative">
                        <div class="absolute inset-0 bg-brand/20 opacity-0 group-hover:opacity-100 transition-opacity z-10"></div>
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=1976&auto=format&fit=crop" alt="Kepala Madrasah" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="p-6 text-center relative z-20 bg-white group-hover:-mt-4 transition-all duration-300 rounded-t-2xl">
                        <h4 class="font-bold text-gray-800 text-lg mb-1">Onasi Kamilah, S.Pd., M.M</h4>
                        <p class="text-brand text-sm font-medium">Kepala Madrasah</p>
                    </div>
                </div>

                <!-- Teacher Card 2 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group">
                    <div class="aspect-[3/4] overflow-hidden relative">
                        <div class="absolute inset-0 bg-brand/20 opacity-0 group-hover:opacity-100 transition-opacity z-10"></div>
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=1974&auto=format&fit=crop" alt="Asril" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="p-6 text-center relative z-20 bg-white group-hover:-mt-4 transition-all duration-300 rounded-t-2xl">
                        <h4 class="font-bold text-gray-800 text-lg mb-1">Asril, M. Pd.</h4>
                        <p class="text-brand text-sm font-medium">Waka Kurikulum</p>
                    </div>
                </div>

                <!-- Teacher Card 3 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group">
                    <div class="aspect-[3/4] overflow-hidden relative">
                        <div class="absolute inset-0 bg-brand/20 opacity-0 group-hover:opacity-100 transition-opacity z-10"></div>
                        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=1976&auto=format&fit=crop" alt="Kiki Ayu" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="p-6 text-center relative z-20 bg-white group-hover:-mt-4 transition-all duration-300 rounded-t-2xl">
                        <h4 class="font-bold text-gray-800 text-lg mb-1">Kiki Ayu Merlin, S.Pd., Gr.</h4>
                        <p class="text-brand text-sm font-medium">Guru Konseling</p>
                    </div>
                </div>

                <!-- Teacher Card 4 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group">
                    <div class="aspect-[3/4] overflow-hidden relative">
                        <div class="absolute inset-0 bg-brand/20 opacity-0 group-hover:opacity-100 transition-opacity z-10"></div>
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=1974&auto=format&fit=crop" alt="Danang" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="p-6 text-center relative z-20 bg-white group-hover:-mt-4 transition-all duration-300 rounded-t-2xl">
                        <h4 class="font-bold text-gray-800 text-lg mb-1">Danang, S.Kom</h4>
                        <p class="text-brand text-sm font-medium">Staff TU / IT</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 md:hidden flex justify-center">
                <a href="#" class="btn-outline">Lihat Semua Guru</a>
            </div>
        </div>
    </section>

    <!-- Artikel & Berita Section -->
    <section class="py-20 bg-white border-t border-gray-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand/10 text-brand font-semibold text-sm mb-4">
                        <span class="w-2 h-2 rounded-full bg-brand"></span>
                        PUBLIKASI
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800">
                        Artikel dan Berita Sekolah
                    </h2>
                </div>
                <a href="#" class="group hidden md:flex items-center gap-2 text-brand font-semibold hover:text-brand-dark transition-colors">
                    Lihat Semua
                    <span class="w-8 h-8 rounded-full bg-brand/10 flex items-center justify-center group-hover:bg-brand group-hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Main Featured Article -->
                <div class="lg:col-span-7 group cursor-pointer">
                    <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 h-full flex flex-col">
                        <div class="relative overflow-hidden aspect-[16/9]">
                            <!-- Placeholder gradient mapped to Gelar Karya -->
                            <div class="absolute inset-0 bg-gradient-to-br from-orange-400 to-red-600 flex flex-col items-center justify-center text-white p-6 text-center transform group-hover:scale-105 transition-transform duration-700">
                                <h3 class="text-4xl md:text-5xl font-black mb-2 shadow-sm">GELAR KARYA P5</h3>
                                <p class="text-xl md:text-2xl font-bold italic">SUARA DEMOKRASI</p>
                            </div>
                            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-brand shadow-sm">Terbaru</div>
                        </div>
                        <div class="p-6 flex-grow flex flex-col justify-center">
                            <div class="flex items-center gap-4 text-sm text-gray-500 mb-3">
                                <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg> 22 Jan 2026</span>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-brand transition-colors">Gelar Karya P5: Suara Demokrasi MTsN 1 Lahat</h3>
                            <p class="text-gray-600 mb-6 line-clamp-3">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum.
                            </p>
                            <div class="mt-auto">
                                <span class="text-brand font-semibold flex items-center gap-2 group-hover:gap-3 transition-all">
                                    Baca Selengkapnya
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Side Articles List -->
                <div class="lg:col-span-5 flex flex-col gap-6">
                    <!-- Article Side Item 1 -->
                    <div class="flex gap-4 bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group cursor-pointer">
                        <div class="w-32 h-32 rounded-xl overflow-hidden flex-shrink-0 relative">
                            <div class="absolute inset-0 bg-gradient-to-br from-blue-700 to-indigo-900 flex flex-col items-center justify-center text-white transform group-hover:scale-110 transition-transform duration-500">
                                <p class="text-sm font-black text-center">HARI BATIK</p>
                            </div>
                        </div>
                        <div class="flex flex-col justify-center">
                            <span class="text-xs text-gray-500 mb-1 flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg> 02 Okt 2025</span>
                            <h4 class="font-bold text-gray-800 text-lg mb-2 leading-tight group-hover:text-brand transition-colors line-clamp-2">Peringatan Hari Batik Nasional di MTsN 1 Lahat</h4>
                            <span class="text-brand text-sm font-semibold mt-auto">Lihat Selengkapnya</span>
                        </div>
                    </div>

                    <!-- Article Side Item 2 -->
                    <div class="flex gap-4 bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group cursor-pointer">
                        <div class="w-32 h-32 rounded-xl overflow-hidden flex-shrink-0 relative">
                            <div class="absolute inset-0 bg-gradient-to-br from-green-600 to-emerald-800 flex flex-col items-center justify-center text-white transform group-hover:scale-110 transition-transform duration-500">
                                <p class="text-sm font-black text-center px-1">JUARA VIDEO</p>
                            </div>
                        </div>
                        <div class="flex flex-col justify-center">
                            <span class="text-xs text-gray-500 mb-1 flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg> 15 Sep 2025</span>
                            <h4 class="font-bold text-gray-800 text-lg mb-2 leading-tight group-hover:text-brand transition-colors line-clamp-2">Siswa MTsN 1 Lahat Raih Juara Lomba Video Konten</h4>
                            <span class="text-brand text-sm font-semibold mt-auto">Lihat Selengkapnya</span>
                        </div>
                    </div>

                    <!-- Article Side Item 3 -->
                    <div class="flex gap-4 bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group cursor-pointer">
                        <div class="w-32 h-32 rounded-xl overflow-hidden flex-shrink-0 relative">
                            <div class="absolute inset-0 bg-gradient-to-br from-red-500 to-red-700 flex flex-col items-center justify-center text-white transform group-hover:scale-110 transition-transform duration-500">
                                <p class="text-sm font-black text-center px-1">BAYAR PAJAK</p>
                            </div>
                        </div>
                        <div class="flex flex-col justify-center">
                            <span class="text-xs text-gray-500 mb-1 flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg> 20 Agu 2025</span>
                            <h4 class="font-bold text-gray-800 text-lg mb-2 leading-tight group-hover:text-brand transition-colors line-clamp-2">Kampanye Edukasi Pajak untuk Generasi Muda</h4>
                            <span class="text-brand text-sm font-semibold mt-auto">Lihat Selengkapnya</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 md:hidden flex justify-center">
                <a href="#" class="btn-outline">Lihat Semua Berita</a>
            </div>
        </div>
    </section>
</div>