<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masyayikh - Pesantren Kunuuzul Imam Kauman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Amiri:wght@700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        .font-arabic { font-family: 'Amiri', serif; }
        .glass-nav { backdrop-filter: blur(10px); }
        .dropdown-menu { transform: translateY(10px); transition: all 0.3s ease; }
        .group:hover .dropdown-menu { transform: translateY(0); opacity: 1; visibility: visible; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        .bio-text {
            text-align: justify;
            line-height: 1.8;
            font-size: 1rem;
            color: #334155;
        }
        .dark .bio-text { color: #cbd5e1; }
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
                    <li class="nav-item relative px-4 py-2 cursor-pointer"><a href="/index.">HOME</a></li>
                    <li class="nav-item group relative px-4 py-2 cursor-pointer text-amber-600 active-menu">
                        <a href="#" class="flex items-center gap-1">PROFIL <span class="text-[8px] opacity-50 group-hover:rotate-180 transition-transform">▼</span></a>
                        <div class="dropdown-menu absolute top-full left-0 opacity-0 invisible bg-white dark:bg-emerald-900 shadow-2xl rounded-xl p-2 min-w-[180px] border border-gray-100 dark:border-emerald-800 text-emerald-900 dark:text-white font-bold text-[10px]">
                            <a href="/profil" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition uppercase">Sejarah Pondok</a>
                            <a href="/profil#visi-misi" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition uppercase">Visi & Misi</a>
                            <a href="/masyayikh" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition uppercase">Masyayikh</a>
                        </div>
                    </li>
                    <li class="nav-item relative px-4 py-2 cursor-pointer uppercase"><a href="/berita">BERITA</a></li>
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

            <div class="flex items-center space-x-3">
                <div class="relative flex items-center">
                    <input type="text" id="search-input" class="w-0 opacity-0 bg-slate-100 dark:bg-emerald-900/50 border border-emerald-200 dark:border-emerald-800 rounded-full py-1.5 px-4 text-xs focus:outline-none transition-all duration-500" placeholder="Cari...">
                    <button id="search-toggle" class="p-2 text-emerald-900 dark:text-white hover:text-amber-600 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </button>
                </div>
                <button class="bg-amber-600 text-white px-5 py-2 rounded-lg text-[10px] font-bold hover:bg-amber-700 shadow-md transition uppercase tracking-widest">Log in</button>
            </div>
        </div>
    </nav>

    <header class="w-full h-[55vh] md:h-[65vh] relative overflow-hidden">
        <img src="https://images.unsplash.com/photo-1590076215667-875d4ef2d99c?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950 via-emerald-950/20 to-transparent flex items-end">
            <div class="container mx-auto px-4 pb-16">
                <h2 class="font-arabic text-5xl text-amber-500 mb-2">مشايخنا الكرام</h2>
                <h3 class="text-3xl md:text-5xl font-bold text-white uppercase tracking-tighter">Masyayikh Kami</h3>
            </div>
        </div>
    </header>

    <section class="py-16 overflow-hidden bg-white dark:bg-emerald-950">
        <div class="w-full px-4">
            <div class="flex justify-between items-center mb-8">
                <h4 class="text-xl font-bold text-emerald-900 dark:text-amber-500 uppercase flex items-center gap-3">
                    <span class="w-12 h-1 bg-amber-500 rounded-full"></span> Dewan Guru
                </h4>
                <div class="flex gap-2">
                    <button onclick="document.getElementById('slider').scrollBy({left: -300, behavior: 'smooth'})" class="w-10 h-10 border border-slate-200 dark:border-emerald-800 rounded-full flex items-center justify-center text-emerald-900 dark:text-white hover:bg-amber-500 hover:text-white transition">❮</button>
                    <button onclick="document.getElementById('slider').scrollBy({left: 300, behavior: 'smooth'})" class="w-10 h-10 border border-slate-200 dark:border-emerald-800 rounded-full flex items-center justify-center text-emerald-900 dark:text-white hover:bg-amber-500 hover:text-white transition">❯</button>
                </div>
            </div>
            
            <div id="slider" class="flex gap-4 overflow-x-auto pb-10 hide-scrollbar snap-x snap-mandatory">
                <script>
                    for(let i=1; i<=7; i++) {
                        document.write(`
                            <a href="#profil-${i}" class="group relative min-w-[220px] md:min-w-[240px] snap-start block">
                                <div class="relative h-[350px] overflow-hidden rounded-[2rem] border border-slate-100 dark:border-emerald-800 bg-emerald-900 shadow-md">
                                    <img src="https://via.placeholder.com/300x500" class="w-full h-full object-cover opacity-60 group-hover:scale-105 transition duration-700">
                                    <div class="absolute inset-0 bg-gradient-to-t from-emerald-950 via-transparent to-transparent"></div>
                                    <div class="absolute bottom-0 p-6">
                                        <span class="text-amber-500 text-[8px] font-bold uppercase tracking-[0.3em] mb-1 block">Masyayikh</span>
                                        <h5 class="text-white text-sm font-bold group-hover:text-amber-500 transition-colors">KH. Tokoh Nama ${i}</h5>
                                    </div>
                                </div>
                            </a>
                        `);
                    }
                </script>
            </div>
        </div>
    </section>

    <main class="bg-white dark:bg-emerald-950 pb-24">
        <div class="w-full px-4 space-y-24">
            
            <div id="profil-1" class="pt-10 border-t border-slate-100 dark:border-emerald-900">
                <div class="mb-10">
                    <h2 class="text-3xl md:text-4xl font-bold text-emerald-900 dark:text-white uppercase tracking-tighter">KH. Mas M. Imam Hasan</h2>
                    <p class="text-amber-600 font-bold tracking-[0.4em] text-[10px] mt-2 uppercase">Muassis / Pendiri</p>
                </div>

                <div class="space-y-16">
                    <div>
                        <h3 class="text-xl md:text-2xl font-bold text-emerald-900 dark:text-amber-500 mb-6 uppercase tracking-tighter flex items-center gap-4">
                            Latar Belakang Keluarga <span class="h-px bg-amber-500 flex-1 opacity-30"></span>
                        </h3>
                        <p class="bio-text">
                            Tahun 1906, di Desa Galis Pamekasan Madura, Lora Zaini Mun'im dilahirkan. Lora adalah kata lain dari Gus atau Mas, sebutan kehormatan untuk putera kiai. Beliau merupakan putera pertama dari pasangan KH. Abdul Mun'im dan Ny. Hj. Hamidah. Nama kecil Lora Zaini adalah Abdul Mughni. Sejak lahir, masyarakat Galis berharap banyak pada dirinya, sebab dalam tubuh beliau mengalir darah bangsawan sekaligus Ulama yang mempunyai komitmen kuat pada nilai-ajaran Islam.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl md:text-2xl font-bold text-emerald-900 dark:text-amber-500 mb-6 uppercase tracking-tighter flex items-center gap-4">
                            Latar Belakang Pendidikan <span class="h-px bg-amber-500 flex-1 opacity-30"></span>
                        </h3>
                        <p class="bio-text">
                            Sejak usia dini, Zaini muda telah mendapatkan pendidikan agama dari kedua orang tuanya. Menginjak usia 11 tahun, pada masa penjajahan Belanda, beliau masuk sekolah Wolk School (Sekolah Rakyat) selama empat tahun (1917-1921). Selanjutnya, beliau memperdalam Al-Qur'an beserta tajwidnya kepada KH. M. Kholil dan KH. Muntaha di Pondok Pesantren Bangkalan Madura.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </main>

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
                searchInp.classList.toggle('w-40');
                searchInp.classList.toggle('opacity-0');
                if(!searchInp.classList.contains('w-0')) searchInp.focus();
            });
        });
    </script>
</body>
</html>