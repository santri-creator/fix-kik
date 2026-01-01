<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita - Pesantren Kunuuzul Imam Kauman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Amiri:wght@700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        .font-arabic { font-family: 'Amiri', serif; }
        .glass-nav { backdrop-filter: blur(10px); }
        .dropdown-menu { transform: translateY(10px); transition: all 0.3s ease; }
        .group:hover .dropdown-menu { transform: translateY(0); opacity: 1; visibility: visible; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-emerald-950 transition-colors duration-300">

    <nav class="glass-nav sticky top-0 z-[100] border-b border-gray-200 dark:border-emerald-800 transition-all bg-white/90 dark:bg-emerald-950/90">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center relative">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-emerald-900 rounded-full flex items-center justify-center border-2 border-amber-500 shadow-lg">
                    <span class="text-white font-bold text-[10px] text-center leading-none">PP.KIK</span>
                </div>
                <div id="mobile-menu" class="hidden lg:flex items-center flex-1 justify-end mr-6 relative">
                    <ul id="main-nav" class="flex flex-col lg:flex-row items-center lg:space-x-1 ...">
                    </ul>
                    Pesantren<br>Kunuuzul Imam Kauman
                </div>
            </div>

            <div class="hidden lg:flex items-center flex-1 justify-end mr-6 relative">
                <ul id="main-nav" class="flex items-center space-x-1 text-[10px] font-bold tracking-[0.15em] text-emerald-900 dark:text-emerald-50">
                    <li class="nav-item relative px-4 py-2 cursor-pointer uppercase"><a href="/">HOME</a></li>
                    <li class="nav-item group relative px-4 py-2 cursor-pointer uppercase">
                        <a href="#" class="flex items-center gap-1">PROFIL <span class="text-[8px] opacity-50 group-hover:rotate-180 transition-transform">▼</span></a>
                        <div class="dropdown-menu absolute top-full left-0 opacity-0 invisible bg-white dark:bg-emerald-900 shadow-2xl rounded-xl p-2 min-w-[180px] border border-gray-100 dark:border-emerald-800 font-bold text-[10px]">
                            <a href="/profil#sejarah" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition uppercase">Sejarah Pondok</a>
                            <a href="/profil#visi-misi" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition uppercase">Visi & Misi</a>
                            <a href="/masyayikh" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition uppercase">Masyayikh</a>
                        </div>
                    </li>
                    <li class="nav-item relative px-4 py-2 cursor-pointer uppercase text-amber-600 active-menu"><a href="/berita">BERITA</a></li>
                    <li class="nav-item group relative px-4 py-2 cursor-pointer uppercase">
                        <a href="#" class="flex items-center gap-1">RUBRIK <span class="text-[8px] opacity-50 group-hover:rotate-180 transition-transform">▼</span></a>
                        <div class="dropdown-menu absolute top-full left-0 opacity-0 invisible bg-white dark:bg-emerald-900 shadow-2xl rounded-xl p-2 min-w-[180px] border border-gray-100 dark:border-emerald-800 text-emerald-900 dark:text-white font-bold text-[10px]">
                            <a href="/artikel-islami" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition uppercase">Artikel Islami</a>
                            <a href="/kabar-kauman" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition uppercase">Kabar Kauman</a>
                        </div>
                    </li>
                    <li class="nav-item relative px-4 py-2 cursor-pointer uppercase"><a href="/konsultasi">KONSULTASI</a></li>
                    <li class="nav-item relative px-4 py-2 cursor-pointer uppercase"><a href="/psb">PSB</a></li>
                    <li class="nav-item relative px-4 py-2 cursor-pointer uppercase"><a href="/kontak">KONTAK</a></li>
                </ul>
                <div id="nav-indicator" class="absolute bottom-0 h-0.5 bg-amber-500 transition-all duration-500 ease-in-out opacity-0 pointer-events-none"></div>
            </div>
            <button id="mobile-menu-btn" class="lg:hidden p-2 text-emerald-900 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div class="flex items-center space-x-3">
                <div class="relative flex items-center">
                    <input type="text" id="search-input" class="w-0 opacity-0 bg-slate-100 dark:bg-emerald-900/50 border border-emerald-200 dark:border-emerald-800 rounded-full py-1.5 px-4 text-xs focus:outline-none transition-all duration-500" placeholder="Cari berita...">
                    <button id="search-toggle" class="p-2 text-emerald-900 dark:text-white hover:text-amber-600 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </button>
                </div>
                <button class="bg-amber-600 text-white px-5 py-2 rounded-lg text-[10px] font-bold hover:bg-amber-700 shadow-md transition uppercase tracking-widest">Log in</button>
            </div>
        </div>
    </nav>

    <header class="w-full h-[50vh] md:h-[60vh] relative overflow-hidden bg-emerald-950">
        <img src="https://images.unsplash.com/photo-1504711432869-efd597cdd042?auto=format&fit=crop&q=80" class="w-full h-full object-cover opacity-70">
        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950 via-emerald-950/20 to-transparent flex items-end">
            <div class="container mx-auto px-4 pb-16">
                <h2 class="font-arabic text-5xl text-amber-500 mb-2">أخبار المعهد</h2>
                <h3 class="text-3xl md:text-5xl font-bold text-white uppercase tracking-tighter">Warta Pesantren</h3>
            </div>
        </div>
    </header>

    <section class="py-16 bg-white dark:bg-emerald-950">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="relative group overflow-hidden rounded-[2rem] shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&q=80" class="w-full h-[400px] object-cover group-hover:scale-105 transition duration-700">
                    <div class="absolute top-6 left-6 bg-amber-600 text-white px-4 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest">Terbaru</div>
                </div>
                <div>
                    <span class="text-amber-600 font-bold tracking-[0.3em] text-[10px] uppercase block mb-4">Liputan Khusus</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-emerald-900 dark:text-white uppercase tracking-tighter mb-6 leading-tight">
                        Penerimaan Santri Baru Tahun Ajaran 2025/2026 Telah Dibuka
                    </h2>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed mb-8">
                        Pesantren Kunuuzul Imam Kauman kembali membuka pintu bagi para pencari ilmu yang ingin mendalami Al-Qur'an dan Kitab Kuning dengan kurikulum yang terpadu...
                    </p>
                    <a href="#" class="inline-block bg-emerald-900 text-white px-8 py-3 rounded-xl font-bold text-xs uppercase tracking-[0.2em] hover:bg-amber-600 transition shadow-lg">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-slate-50 dark:bg-emerald-900/10">
        <div class="w-full px-4">
            <h4 class="text-xl md:text-2xl font-bold text-emerald-900 dark:text-amber-500 uppercase flex items-center gap-4 mb-12">
                Berita Terbaru <span class="h-px bg-amber-500 flex-1 opacity-20"></span>
            </h4>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <script>
                    const beritaData = [
                        { tag: "PSB", date: "25 Des 2025", title: "Pendaftaran Santri Baru Gelombang I" },
                        { tag: "Kegiatan", date: "20 Des 2025", title: "Semarak Hari Santri di Lingkungan KIK" },
                        { tag: "Prestasi", date: "15 Des 2025", title: "Santri KIK Juara I MQK Kabupaten" },
                        { tag: "Warta", date: "10 Des 2025", title: "Gedung Perpustakaan Tahap Akhir" },
                        { tag: "Kajian", date: "05 Des 2025", title: "Ngaji Bersama: Membedah Kitab Kuning" },
                        { tag: "Kegiatan", date: "01 Des 2025", title: "Bakti Sosial Santri Untuk Masyarakat" },
                        { tag: "Warta", date: "28 Nov 2025", title: "Kunjungan Studi Banding Jatim" },
                        { tag: "Prestasi", date: "20 Nov 2025", title: "Delegasi KIK Konferensi Ulama" },
                        { tag: "Kajian", date: "15 Nov 2025", title: "Rutinan Sholawat Diba' Malam" },
                        { tag: "Pembangunan", date: "10 Nov 2025", title: "Renovasi Asrama Putra Selesai" },
                        { tag: "Warta", date: "05 Nov 2025", title: "Persiapan Ujian Semester Ganjil" },
                        { tag: "Kegiatan", date: "01 Nov 2025", title: "Pelatihan Kewirausahaan Milenial" }
                    ];

                    beritaData.forEach(item => {
                        document.write(`
                        <div class="bg-white dark:bg-emerald-900/50 rounded-[2rem] overflow-hidden border border-slate-100 dark:border-emerald-800 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 group">
                            <div class="h-44 overflow-hidden relative">
                                <img src="https://via.placeholder.com/600x400" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                                <div class="absolute top-4 left-4 bg-amber-500 text-white px-3 py-1 rounded-full text-[8px] font-bold uppercase tracking-widest">${item.tag}</div>
                            </div>
                            <div class="p-6">
                                <span class="text-slate-400 text-[8px] font-bold uppercase tracking-widest block mb-2">${item.date}</span>
                                <h5 class="text-base font-bold text-emerald-900 dark:text-white uppercase tracking-tight line-clamp-2 mb-3 group-hover:text-amber-500 transition-colors leading-tight">
                                    ${item.title}
                                </h5>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 line-clamp-2 mb-5 leading-relaxed">
                                    Kabar terbaru mengenai perkembangan pesantren dan prestasi santri...
                                </p>
                                <a href="#" class="text-[9px] font-bold text-emerald-900 dark:text-amber-500 uppercase tracking-widest flex items-center gap-2 group-hover:gap-3 transition-all">
                                    Selengkapnya <span>→</span>
                                </a>
                            </div>
                        </div>
                        `);
                    });
                </script>
            </div>
            
            <div class="mt-20 flex justify-center items-center gap-3">
                <button class="w-10 h-10 rounded-full border border-slate-200 text-slate-400 flex items-center justify-center hover:border-amber-500 hover:text-amber-500 transition">❮</button>
                <button class="w-10 h-10 rounded-full bg-amber-500 text-white flex items-center justify-center font-bold shadow-lg">1</button>

                <a href="/berita2" class="w-10 h-10 rounded-full border border-slate-200 text-slate-600 flex items-center justify-center font-bold hover:border-amber-500 hover:text-amber-500 transition">2</a>

                <a href="/berita2" class="w-10 h-10 rounded-full border border-slate-200 text-slate-600 flex items-center justify-center hover:border-amber-500 hover:text-amber-500 transition font-bold">❯</a>
            </div>
        </div>
    </section>

    <footer class="py-10 border-t border-gray-100 dark:border-emerald-900 text-center text-[9px] text-gray-400 uppercase tracking-widest font-bold">
        &copy; 2025 Pesantren Kunuuzul Imam Kauman
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navItems = document.querySelectorAll('.nav-item');
            const indicator = document.querySelector('#nav-indicator');
            const mainNav = document.querySelector('#main-nav');
            const activeMenu = document.querySelector('.active-menu');

            function moveIndicator(el) {
                indicator.style.width = `${el.offsetWidth}px`;
                indicator.style.left = `${el.offsetLeft}px`;
                indicator.style.opacity = '1';
            }
            if (activeMenu) moveIndicator(activeMenu);
            navItems.forEach(item => {
                item.addEventListener('mouseenter', () => moveIndicator(item));
            });
            mainNav.addEventListener('mouseleave', () => {
                if (activeMenu) moveIndicator(activeMenu);
                else indicator.style.opacity = '0';
            });

            const searchBtn = document.getElementById('search-toggle');
            const searchInp = document.getElementById('search-input');
            searchBtn.addEventListener('click', () => {
                searchInp.classList.toggle('w-0');
                searchInp.classList.toggle('w-48');
                searchInp.classList.toggle('opacity-0');
                if(!searchInp.classList.contains('w-0')) searchInp.focus();
            });
        });
    </script>
</body>
</html>