<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Pesantren Kunuuzul Imam Kauman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Amiri:wght@700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        .font-arabic { font-family: 'Amiri', serif; }
        .glass-nav { backdrop-filter: blur(10px); }
        .dropdown-menu { transform: translateY(10px); transition: all 0.3s ease; }
        .group:hover .dropdown-menu { transform: translateY(0); opacity: 1; visibility: visible; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-emerald-950 transition-colors duration-300">

    <nav class="glass-nav sticky top-0 z-[100] border-b border-gray-200 dark:border-emerald-800 transition-all bg-white/90 dark:bg-emerald-950/90">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center relative">
            
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-emerald-900 rounded-full flex items-center justify-center border-2 border-amber-500 shadow-lg">
                    <span class="text-white font-bold text-[10px] text-center leading-none">PP.KIK</span>
                </div>
                <div class="hidden sm:block text-emerald-900 dark:text-white leading-none uppercase tracking-tighter text-sm font-bold">
                    Pesantren<br>Kunuuzul Imam Kauman
                </div>
            </div>

            <div class="hidden lg:flex items-center flex-1 justify-end mr-6 relative">
                <ul id="main-nav" class="flex items-center space-x-1 text-[10px] font-bold tracking-[0.15em] text-emerald-900 dark:text-emerald-50">
                    <li class="nav-item relative px-4 py-2 cursor-pointer"><a href="/index">HOME</a></li>
                    
                    <li class="nav-item group relative px-4 py-2 cursor-pointer text-amber-600 active-menu">
                        <a href="#" class="flex items-center gap-1">PROFIL <span class="text-[8px] opacity-50 group-hover:rotate-180 transition-transform">▼</span></a>
                        <div class="dropdown-menu absolute top-full left-0 opacity-0 invisible bg-white dark:bg-emerald-900 shadow-2xl rounded-xl p-2 min-w-[180px] border border-gray-100 dark:border-emerald-800 text-emerald-900 dark:text-white">
                            <a href="/sejarah" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition">Sejarah Pondok</a>
                            <a href="/sejarah#visi-misi" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition">Visi & Misi</a>
                            <a href="/masyayikh" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition">Masyayikh</a>
                        </div>
                    </li>

                    <li class="nav-item group relative px-4 py-2 cursor-pointer">
                        <a href="/berita" class="flex items-center gap-1">BERITA <span class="text-[8px] opacity-50 group-hover:rotate-180 transition-transform"></span></a>
                        <div class="dropdown-menu absolute top-full left-0 opacity-0 invisible bg-white dark:bg-emerald-900 shadow-2xl rounded-xl p-2 min-w-[180px] border border-gray-100 dark:border-emerald-800 text-emerald-900 dark:text-white">
                        </div>
                    </li>

                    <li class="nav-item group relative px-4 py-2 cursor-pointer">
                        <a href="#" class="flex items-center gap-1">RUBRIK <span class="text-[8px] opacity-50 group-hover:rotate-180 transition-transform">▼</span></a>
                        <div class="dropdown-menu absolute top-full left-0 opacity-0 invisible bg-white dark:bg-emerald-900 shadow-2xl rounded-xl p-2 min-w-[180px] border border-gray-100 dark:border-emerald-800 text-emerald-900 dark:text-white font-bold">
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

            <div class="flex items-center space-x-3">
                <div class="relative flex items-center">
                    <input type="text" id="search-input" class="w-0 opacity-0 bg-slate-100 dark:bg-emerald-900/50 border border-emerald-200 dark:border-emerald-800 rounded-full py-1.5 px-4 text-xs focus:outline-none transition-all duration-500" placeholder="Cari...">
                    <button id="search-toggle" class="p-2 text-emerald-900 dark:text-white hover:text-amber-600 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </button>
                </div>
                <div class="h-6 w-px bg-gray-300 dark:bg-emerald-800 mx-1"></div>
                <button class="bg-amber-600 text-white px-5 py-2 rounded-lg text-[10px] font-bold hover:bg-amber-700 shadow-md transition uppercase tracking-widest">Log in</button>
            </div>
        </div>
    </nav>

    <header class="w-full h-[50vh] md:h-[65vh] relative overflow-hidden">
        <img src="https://images.unsplash.com/photo-1590076215667-875d4ef2d99c?auto=format&fit=crop&q=80" class="w-full h-full object-cover" alt="Banner">
        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950 via-emerald-950/20 to-transparent flex items-end">
            <div class="container mx-auto px-4 pb-16">
                <h2 class="font-arabic text-5xl text-amber-500 mb-2">نبذة عن المعهد</h2>
                <h3 class="text-3xl md:text-5xl font-bold text-white uppercase tracking-tighter">Profil Pesantren</h3>
            </div>
        </div>
    </header>

    <main class="py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row gap-12">
                
                <div class="lg:w-8/12">
                    <section id="sejarah" class="mb-16 scroll-mt-32">
                        <h4 class="text-2xl font-bold text-emerald-900 dark:text-amber-500 uppercase mb-8 flex items-center gap-3">
                            <span class="w-12 h-1 bg-amber-500 rounded-full"></span> Sejarah Pondok
                        </h4>
                        <div class="text-slate-700 dark:text-emerald-50 leading-relaxed text-base text-justify space-y-6 font-medium">
                            <p>Pesantren Kunuuzul Imam Kauman (PP.KIK) berdiri sebagai mercusuar pendidikan Islam yang konsisten menjaga tradisi *Ahlussunnah wal Jama'ah*.</p>
                            <p>Sejarah panjang PP.KIK diwarnai dengan dedikasi para pengasuh dalam membimbing santri untuk menjadi pribadi yang berakhlakul karimah, mandiri, dan bermanfaat bagi masyarakat luas.</p>
                        </div>
                    </section>

                    <section id="visi-misi" class="bg-emerald-900 text-white p-10 rounded-[3rem] shadow-2xl border-b-8 border-amber-500">
                        <h4 class="text-center text-2xl font-bold mb-10 uppercase tracking-widest text-amber-500">Visi & Misi</h4>
                        <div class="grid md:grid-cols-2 gap-10 text-sm">
                            <div class="border-l-2 border-amber-500/50 pl-6">
                                <h5 class="font-bold text-amber-500 mb-2 uppercase">Visi</h5>
                                <p class="italic opacity-80">"Mencetak insan kamil yang kokoh akidahnya, mulia akhlaknya, dan unggul intelektualnya."</p>
                            </div>
                            <div class="border-l-2 border-amber-500/50 pl-6">
                                <h5 class="font-bold text-amber-500 mb-2 uppercase">Misi</h5>
                                <ul class="space-y-3 opacity-80">
                                    <li>• Kurikulum berbasis Kitab Turots.</li>
                                    <li>• Pembentukan kemandirian santri.</li>
                                    <li>• Dakwah Islam Rahmatan lil 'Alamin.</li>
                                </ul>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="lg:w-4/12">
                    <div class="bg-white dark:bg-emerald-900/40 p-6 rounded-2xl border border-slate-200 dark:border-emerald-800 shadow-sm sticky top-24">
                        <div class="mb-6">
                            <h3 class="text-2xl font-bold text-slate-800 dark:text-white">Rekomendasi</h3>
                            <div class="w-12 h-1 bg-orange-500 mt-1"></div>
                        </div>

                        <div class="space-y-6">
                            <div class="flex gap-4 group cursor-pointer items-start border-b border-slate-50 dark:border-emerald-800 pb-4">
                                <div class="flex-1">
                                    <h5 class="text-[13px] font-bold text-slate-800 dark:text-emerald-50 leading-snug group-hover:text-emerald-700 dark:group-hover:text-amber-500 transition line-clamp-2">
                                        Selamat Datang Santri Baru Tahap II Tahun 2025
                                    </h5>
                                    <div class="flex justify-between items-center mt-2">
                                        <span class="text-[9px] text-slate-400 font-medium">📅 15 Juli 2025</span>
                                        <span class="text-[9px] text-slate-400 font-bold uppercase">Berita</span>
                                    </div>
                                </div>
                                <div class="w-14 h-14 rounded-lg overflow-hidden flex-shrink-0 shadow-sm">
                                    <img src="https://via.placeholder.com/100" class="w-full h-full object-cover">
                                </div>
                            </div>

                            <div class="flex gap-4 group cursor-pointer items-start border-b border-slate-50 dark:border-emerald-800 pb-4">
                                <div class="flex-1">
                                    <h5 class="text-[13px] font-bold text-slate-800 dark:text-emerald-50 leading-snug group-hover:text-emerald-700 dark:group-hover:text-amber-500 transition line-clamp-2">
                                        KH. Mas M. Imam Hasan
                                    </h5>
                                    <div class="flex justify-between items-center mt-2">
                                        <span class="text-[9px] text-slate-400 font-medium">📅 27 Juli 2025</span>
                                        <span class="text-[9px] text-slate-400 font-bold uppercase">Sejarah</span>
                                    </div>
                                </div>
                                <div class="w-14 h-14 rounded-lg overflow-hidden flex-shrink-0 shadow-sm">
                                    <img src="https://via.placeholder.com/100" class="w-full h-full object-cover">
                                </div>
                            </div>

                            <div class="flex gap-4 group cursor-pointer items-start border-b border-slate-50 dark:border-emerald-800 pb-4">
                                <div class="flex-1">
                                    <h5 class="text-[13px] font-bold text-slate-800 dark:text-emerald-50 leading-snug group-hover:text-emerald-700 dark:group-hover:text-amber-500 transition line-clamp-2">
                                        KH. Mas Ahmad Syaifi Faroidh
                                    </h5>
                                    <div class="flex justify-between items-center mt-2">
                                        <span class="text-[9px] text-slate-400 font-medium">📅 03 Agustus 2025</span>
                                        <span class="text-[9px] text-slate-400 font-bold uppercase">Sejarah</span>
                                    </div>
                                </div>
                                <div class="w-14 h-14 rounded-lg overflow-hidden flex-shrink-0 shadow-sm">
                                    <img src="https://via.placeholder.com/100" class="w-full h-full object-cover">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <footer class="py-10 border-t border-gray-100 dark:border-emerald-900 text-center">
        <p class="text-[9px] text-gray-400 uppercase tracking-widest font-bold">&copy; 2025 Pesantren Kunuuzul Imam Kauman</p>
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
                searchInp.classList.toggle('w-40');
                searchInp.classList.toggle('opacity-0');
                if(!searchInp.classList.contains('w-0')) searchInp.focus();
            });
        });
    </script>
</body>
</html>