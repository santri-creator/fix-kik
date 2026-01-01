<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pondok Pesantren Salaf Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Plus Jakarta Sans', 'sans-serif'],
                        'arabic': ['Amiri', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
    .glass-nav {
        background-color: rgba(255, 255, 255, 0.8); /* Putih transparan */
        backdrop-filter: blur(12px); /* Efek blur kaca */
        -webkit-backdrop-filter: blur(12px);
    }
    
    /* Untuk Mode Gelap */
    .dark .glass-nav {
        background-color: rgba(6, 78, 59, 0.8); /* Emerald-900 transparan */
    }
    
</style>

<style>
    /* Animasi muncul dari bawah secara perlahan */
    @keyframes smoothFadeUp {
        0% {
            opacity: 0;
            transform: translateY(20px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Class standar untuk semua elemen */
    .fade-reveal {
        opacity: 0;
        animation: smoothFadeUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
    }

    /* Jeda waktu agar muncul satu per satu (Stagger) */
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }
    .delay-4 { animation-delay: 0.4s; }
</style>

</head>
<body class="bg-slate-50 text-slate-900 dark:bg-emerald-950 dark:text-slate-100 transition-colors duration-300">

    <nav class="glass-nav sticky top-0 z-[100] border-b border-gray-200 dark:border-emerald-800 transition-all bg-white/80 backdrop-blur-md dark:bg-emerald-950/80">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center relative">
        
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 bg-emerald-900 rounded-full flex items-center justify-center border-2 border-amber-500 shadow-lg">
                <span class="text-white font-bold text-[10px] text-center leading-none">PP.KIK</span>
            </div>
            <div class="hidden sm:block">
                <h1 class="font-bold text-emerald-900 dark:text-white leading-none uppercase tracking-tighter text-sm">Pesantren<br>Kunuuzul Imam Kauman</h1>
            </div>
        </div>

        <div class="hidden lg:flex items-center flex-1 justify-end mr-6 relative">
            <ul id="main-nav" class="flex items-center space-x-1 text-[10px] font-bold tracking-[0.15em] text-emerald-900 dark:text-emerald-50">
                
                <li class="nav-item relative px-4 py-2 cursor-pointer transition-all duration-300">
                    <a href="/" class="flex items-center gap-1">HOME</a>
                </li>

                <li class="nav-item group relative px-4 py-2 cursor-pointer transition-all duration-300">
                    <a href="#" class="flex items-center gap-1">PROFIL <span class="text-[8px] opacity-50 group-hover:rotate-180 transition-transform">▼</span></a>
                    <div class="absolute top-full left-0 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0 bg-white dark:bg-emerald-900 shadow-2xl rounded-xl p-2 min-w-[180px] border border-gray-100 dark:border-emerald-800 text-emerald-900 dark:text-white">
                        <a href="/profil" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition">Sejarah Pondok</a>
                        <a href="/profil#visi-misi" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition">Visi & Misi</a>
                        <a href="/masyayikh" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition">Masyayikh</a>
                    </div>
                </li>

                <li class="nav-item group relative px-4 py-2 cursor-pointer transition-all duration-300">
                    <a href="/berita" class="flex items-center gap-1 text-nowrap">BERITA <span class="text-[8px] opacity-50 group-hover:rotate-180 transition-transform"></span></a>
                    <div class="absolute top-full left-0 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0 bg-white dark:bg-emerald-900 shadow-2xl rounded-xl p-2 min-w-[180px] border border-gray-100 dark:border-emerald-800 text-emerald-900 dark:text-white">
                    </div>
                </li>

                <li class="nav-item group relative px-4 py-2 cursor-pointer transition-all duration-300">
                    <a href="/rubrik" class="flex items-center gap-1">RUBRIK <span class="text-[8px] opacity-50 group-hover:rotate-180 transition-transform">▼</span></a>
                    <div class="absolute top-full left-0 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0 bg-white dark:bg-emerald-900 shadow-2xl rounded-xl p-2 min-w-[180px] border border-gray-100 dark:border-emerald-800 text-emerald-900 dark:text-white">
                        <a href="/artikel-islami" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition">Artikel Islami</a>
                        <a href="/kabar-kauman" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg transition">Kabar Kauman</a>
                    </div>
                </li>

                <li class="nav-item relative px-4 py-2 cursor-pointer transition-all duration-300 uppercase">
                    <a href="/konsultasi">KONSULTASI</a>
                </li>

                <li class="nav-item relative px-4 py-2 cursor-pointer transition-all duration-300 uppercase">
                    <a href="/psb">PSB</a>
                </li>
                
                <li class="nav-item relative px-4 py-2 cursor-pointer transition-all duration-300 uppercase">
                    <a href="/kontak">KONTAK</a>
                </li>
            </ul>
            <div id="nav-indicator" class="absolute bottom-0 h-0.5 bg-amber-500 transition-all duration-500 ease-in-out opacity-0 pointer-events-none"></div>
        </div>

        <div class="flex items-center space-x-3">
            <div class="relative flex items-center">
                <input type="text" id="search-input" class="w-0 opacity-0 bg-slate-100 dark:bg-emerald-900/50 border border-emerald-200 dark:border-emerald-800 rounded-full py-1.5 px-4 text-xs focus:outline-none transition-all duration-500 ease-in-out" placeholder="Cari...">
                <button id="search-toggle" class="p-2 text-emerald-900 dark:text-white hover:text-amber-600 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </button>
            </div>
            <div class="h-6 w-px bg-gray-300 dark:bg-emerald-800 mx-1"></div>
            <button class="bg-amber-600 text-white px-5 py-2 rounded-lg text-[10px] font-bold hover:bg-amber-700 shadow-md transition uppercase tracking-widest">Log in</button>
        </div>
        
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navItems = document.querySelectorAll('.nav-item');
            const indicator = document.querySelector('#nav-indicator');
            const mainNav = document.querySelector('#main-nav');

            function moveIndicator(el) {
                if (!indicator) return;
                indicator.style.width = `${el.offsetWidth}px`;
                indicator.style.left = `${el.offsetLeft}px`;
                indicator.style.opacity = '1';
            }

            navItems.forEach(item => {
                item.addEventListener('mouseenter', () => moveIndicator(item));
                item.addEventListener('click', function() {
                    navItems.forEach(nav => nav.classList.remove('text-amber-600'));
                    this.classList.add('text-amber-600');
                    moveIndicator(this);
                });
            });

            if(mainNav) {
                mainNav.addEventListener('mouseleave', () => {
                    const activeItem = Array.from(navItems).find(item => item.classList.contains('text-amber-600'));
                    if (activeItem) moveIndicator(activeItem);
                    else indicator.style.opacity = '0';
                });
            }
        });
    </script>
</nav>

<script>
    const searchToggle = document.getElementById('search-toggle');
    const searchInput = document.getElementById('search-input');
    const searchIcon = document.getElementById('search-icon');
    const closeIcon = document.getElementById('close-icon');

    searchToggle.addEventListener('click', () => {
        const isOpen = searchInput.classList.contains('w-48');

        if (!isOpen) {
            // Membuka Search Bar
            searchInput.classList.remove('w-0', 'opacity-0');
            searchInput.classList.add('w-48', 'opacity-100', 'ml-2');
            searchIcon.classList.add('hidden');
            closeIcon.classList.remove('hidden');
            searchInput.focus();
        } else {
            // Menutup Search Bar
            closeSearch();
        }
    });

    // Menutup jika klik di luar area search
    document.addEventListener('click', (e) => {
        if (!searchToggle.contains(e.target) && !searchInput.contains(e.target)) {
            closeSearch();
        }
    });

    // Fungsi untuk menutup
    function closeSearch() {
        searchInput.classList.add('w-0', 'opacity-0');
        searchInput.classList.remove('w-48', 'opacity-100', 'ml-2');
        searchIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');
        searchInput.value = ''; // Reset isi pencarian
    }

    // Aksi saat menekan Enter
    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            alert('Mencari: ' + searchInput.value); 
            // Di sini Anda bisa arahkan ke halaman hasil cari, misal:
            // window.location.href = '/search?q=' + searchInput.value;
        }
    });
</script>
        </div>
    </nav>
    <nav class="header-active bg-white ...">
    </nav>
    <style>
    /* Warna teks saat menu aktif/diklik */
    .nav-active {
        color: #d97706 !important; /* Warna Amber-600 */
        font-weight: 800;
    }

    /* Memastikan indicator garis bawah selalu di atas border navigasi */
    #nav-indicator {
        height: 3px; /* Tebal garis */
        border-radius: 2px 2px 0 0;
        z-index: 10;
        bottom: -1px; /* Menempel tepat di garis border-b navbar */
    }
</style>

    <script>
    const navItems = document.querySelectorAll('.nav-item');
    const indicator = document.querySelector('#nav-indicator');
    const mainNav = document.querySelector('#main-nav');

    // Fungsi utama untuk memindahkan garis
    function setActive(el) {
        // Hapus warna oranye dari semua menu
        navItems.forEach(item => item.classList.remove('nav-active'));
        
        // Tambahkan warna oranye ke menu yang dipilih
        el.classList.add('nav-active');

        // Pindahkan garis bawah (indicator)
        indicator.style.width = `${el.offsetWidth}px`;
        indicator.style.left = `${el.offsetLeft}px`;
        indicator.style.opacity = '1';
    }

    navItems.forEach(item => {
        // Efek Hover: Garis mengikuti kursor
        item.addEventListener('mouseenter', (e) => {
            indicator.style.width = `${e.currentTarget.offsetWidth}px`;
            indicator.style.left = `${e.currentTarget.offsetLeft}px`;
            indicator.style.opacity = '1';
        });

        // Efek Klik: Mengunci posisi garis dan warna
        item.addEventListener('click', function() {
            setActive(this);
            // Simpan status di memori sementara jika perlu
            this.setAttribute('data-active', 'true');
        });
    });

    // Saat mouse keluar dari area navigasi, garis balik ke menu yang sedang aktif
    mainNav.addEventListener('mouseleave', () => {
        const currentActive = document.querySelector('.nav-active');
        if (currentActive) {
            indicator.style.width = `${currentActive.offsetWidth}px`;
            indicator.style.left = `${currentActive.offsetLeft}px`;
        } else {
            indicator.style.opacity = '0';
        }
    });

    // Inisialisasi: Set Home sebagai aktif saat pertama kali buka
    window.addEventListener('DOMContentLoaded', () => {
        const homeMenu = navItems[0]; 
        if(homeMenu) setActive(homeMenu);
    });
</script>
    

    <header class="relative h-[500px] w-full overflow-hidden bg-slate-900">
    <div id="header-slider" class="flex transition-transform duration-1000 ease-in-out h-full w-full">
        
        <div class="min-w-full relative h-full">
            <img src= class="w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 flex flex-col justify-center px-6 md:px-20 bg-gradient-to-r from-black/80 via-black/40 to-transparent">
                <span class="bg-amber-600 text-[10px] font-bold text-white px-3 py-1 rounded w-fit mb-4 uppercase tracking-[0.2em]">Visi Misi</span>
                <h2 class="text-4xl md:text-6xl font-bold text-white leading-tight max-w-4xl">
                    Mewujudkan Generasi <span class="text-emerald-400">Tafaqquh Fiddin</span> yang Berakhlakul Karimah
                </h2>
                <p class="text-gray-300 mt-6 max-w-xl text-sm md:text-base leading-relaxed">
                    Menjadi pusat keunggulan pendidikan Islam salaf yang mengintegrasikan nilai-nilai luhur kepesantrenan dengan kemajuan teknologi modern.
                </p>
                <div class="mt-8 flex gap-4">
                    <a href="/formulir-psb" class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3 rounded-full font-bold text-xs uppercase tracking-widest transition shadow-lg">Daftar Sekarang</a>
                </div>
            </div>
        </div>

        <div class="min-w-full relative h-full">
            <img src="https://images.unsplash.com/photo-1541339907198-e08756ebafe3?q=80&w=2000" class="w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 flex flex-col justify-center px-6 md:px-20 bg-gradient-to-r from-black/80 via-black/40 to-transparent">
                <span class="bg-emerald-600 text-[10px] font-bold text-white px-3 py-1 rounded w-fit mb-4 uppercase tracking-[0.2em]">Penerimaan Santri Baru</span>
                <h2 class="text-4xl md:text-6xl font-bold text-white leading-tight max-w-4xl">
                    Pendaftaran Santri Baru <br> <span class="text-amber-500">Tahun Ajaran 2025/2026</span>
                </h2>
                <p class="text-gray-300 mt-6 max-w-xl text-sm md:text-base italic">
                    "Mari bergabung bersama ribuan santri dari seluruh penjuru Nusantara untuk menimba ilmu di bumi Sukorejo."
                </p>
                <div class="mt-8">
                    <a href="/formulir" class="bg-white text-emerald-900 px-8 py-3 rounded-full font-bold text-xs uppercase tracking-widest transition shadow-lg hover:bg-gray-100">Brosur Digital</a>
                </div>
            </div>
        </div>

        <div class="min-w-full relative h-full">
            <img src="https://images.unsplash.com/photo-1523050335392-93851179ae22?q=80&w=2000" class="w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 flex flex-col justify-center px-6 md:px-20 bg-gradient-to-r from-black/80 via-black/40 to-transparent">
                <span class="bg-blue-600 text-[10px] font-bold text-white px-3 py-1 rounded w-fit mb-4 uppercase tracking-[0.2em]">Sejarah Abadi</span>
                <h2 class="text-4xl md:text-6xl font-bold text-white leading-tight max-w-4xl">
                    Lebih dari Satu Abad <br> Mengabdi untuk <span class="text-blue-400">Umat & Bangsa</span>
                </h2>
                <p class="text-gray-300 mt-6 max-w-xl text-sm md:text-base">
                    Didirikan pada tahun 1914, terus konsisten menjaga transmisi keilmuan para ulama salaf di tengah arus modernisasi global.
                </p>
            </div>
        </div>

    </div>

    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex gap-3 z-20">
        <div class="dot w-3 h-3 rounded-full bg-white/30 cursor-pointer transition-all duration-300 border border-white/50" onclick="moveHeaderSlide(0)"></div>
        <div class="dot w-3 h-3 rounded-full bg-white/30 cursor-pointer transition-all duration-300 border border-white/50" onclick="moveHeaderSlide(1)"></div>
        <div class="dot w-3 h-3 rounded-full bg-white/30 cursor-pointer transition-all duration-300 border border-white/50" onclick="moveHeaderSlide(2)"></div>
    </div>

    <div class="absolute bottom-0 left-0 h-1 bg-emerald-500 z-30 transition-all" id="header-progress" style="width: 0%;"></div>
</header>

<script>
    const headerSlider = document.getElementById('header-slider');
    const headerProgress = document.getElementById('header-progress');
    const dots = document.querySelectorAll('.dot');
    let headerIndex = 0;
    const totalHeaderSlides = 3;

    function moveHeaderSlide(n) {
        headerIndex = n;
        updateHeaderUI();
    }

    function updateHeaderUI() {
        // Geser slide
        headerSlider.style.transform = `translateX(-${headerIndex * 100}%)`;
        
        // Update Dots
        dots.forEach((dot, i) => {
            dot.classList.toggle('bg-white', i === headerIndex);
            dot.classList.toggle('w-8', i === headerIndex); // Buat dot aktif lebih panjang
            dot.classList.toggle('bg-white/30', i !== headerIndex);
        });

        // Reset Progress Bar
        headerProgress.style.transition = 'none';
        headerProgress.style.width = '0%';
        setTimeout(() => {
            headerProgress.style.transition = 'width 3000ms linear';
            headerProgress.style.width = '100%';
        }, 50);
    }

    function autoHeaderSlide() {
        headerIndex = (headerIndex + 1) % totalHeaderSlides;
        updateHeaderUI();
    }

    // Inisialisasi Pertama
    updateHeaderUI();
    setInterval(autoHeaderSlide, 3000);
</script>

    <section class="py-10 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 h-auto lg:h-[500px]">
            
            <div class="md:col-span-1 grid grid-rows-2 gap-4">
                <div class="relative overflow-hidden rounded-2xl group cursor-pointer">
                    <img src="https://via.placeholder.com/400x300" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent p-5 flex flex-col justify-end">
                        <span class="bg-emerald-600 text-[8px] font-bold text-white px-2 py-0.5 rounded w-fit mb-2 uppercase">Artikel</span>
                        <h4 class="text-sm font-bold text-white leading-tight">Bersabar di Tengah Bencana: Hikmah dan Janji Indah dari Allah</h4>
                        <p class="text-[8px] text-gray-300 mt-2">REDAKSI • 4 MINGGU AGO</p>
                    </div>
                </div>
                <div class="relative overflow-hidden rounded-2xl group cursor-pointer">
                    <img src="https://via.placeholder.com/400x300" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent p-5 flex flex-col justify-end">
                        <span class="bg-emerald-600 text-[8px] font-bold text-white px-2 py-0.5 rounded w-fit mb-2 uppercase">Artikel</span>
                        <h4 class="text-sm font-bold text-white leading-tight">Sayidah Fatimah az-Zahra: Teladan Abadi bagi Perempuan Masa Kini</h4>
                        <p class="text-[8px] text-gray-300 mt-2">REDAKSI • 4 MINGGU AGO</p>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2 relative overflow-hidden rounded-2xl group shadow-xl">
                <div id="slider-container" class="flex transition-transform duration-1000 ease-in-out h-full w-full">
                    <div class="min-w-full relative h-full">
                        <img src="https://via.placeholder.com/800x600" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent p-10 flex flex-col justify-end">
                            <span class="bg-emerald-500 text-[10px] font-bold text-white px-3 py-1 rounded w-fit mb-3 uppercase tracking-widest">Berita Utama</span>
                            <h4 class="text-3xl font-bold text-white leading-tight">Road to Imni, Ujian Penentu bagi Murid Kelas Akhir</h4>
                            <p class="text-[10px] text-gray-300 mt-4 uppercase">REDAKSI • 2 MINGGU AGO</p>
                        </div>
                    </div>
                    <div class="min-w-full relative h-full">
                        <img src="https://via.placeholder.com/800x600/064e3b/ffffff" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 p-10 flex flex-col justify-end">
                            <span class="bg-amber-500 text-[10px] font-bold text-white px-3 py-1 rounded w-fit mb-3 uppercase tracking-widest">Eksklusif</span>
                            <h4 class="text-3xl font-bold text-white leading-tight">Haul Masyayikh: Momentum Mengharap Barokah Guru</h4>
                            <p class="text-[10px] text-gray-300 mt-4 uppercase">REDAKSI • 1 HARI AGO</p>
                        </div>
                    </div>
                </div>
                <div class="absolute bottom-5 right-10 flex gap-2">
                    <div class="w-8 h-1 bg-white/50 rounded-full overflow-hidden"><div id="progress-bar" class="h-full bg-white w-0"></div></div>
                </div>
            </div>

            <div class="md:col-span-1 grid grid-rows-2 gap-4">
                <div class="relative overflow-hidden rounded-2xl group cursor-pointer">
                    <img src="https://via.placeholder.com/400x300" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent p-5 flex flex-col justify-end">
                        <span class="bg-emerald-600 text-[8px] font-bold text-white px-2 py-0.5 rounded w-fit mb-2 uppercase">Bahtsul Masail</span>
                        <h4 class="text-sm font-bold text-white leading-tight">BMW ke-70, Syukur Sidogiri atas Warisan Ulama</h4>
                        <p class="text-[8px] text-gray-300 mt-2">REDAKSI • 1 MINGGU AGO</p>
                    </div>
                </div>
                <div class="relative overflow-hidden rounded-2xl group cursor-pointer">
                    <img src="https://via.placeholder.com/400x300" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent p-5 flex flex-col justify-end">
                        <span class="bg-emerald-600 text-[8px] font-bold text-white px-2 py-0.5 rounded w-fit mb-2 uppercase">Berita</span>
                        <h4 class="text-sm font-bold text-white leading-tight">Evaluasi Belajar Semester Ganjil Santri Baru</h4>
                        <p class="text-[8px] text-gray-300 mt-2">REDAKSI • 2 MINGGU AGO</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    const slider = document.getElementById('slider-container');
    const progress = document.getElementById('progress-bar');
    let index = 0;
    const totalSlides = 2; // Sesuaikan dengan jumlah slide di HTML

    function nextSlide() {
        index++;
        if (index >= totalSlides) index = 0;
        slider.style.transform = `translateX(-${index * 100}%)`;
        
        // Reset & Jalankan Animasi Progress Bar
        progress.style.transition = 'none';
        progress.style.width = '0%';
        setTimeout(() => {
            progress.style.transition = 'width 3000ms linear';
            progress.style.width = '100%';
        }, 10);
    }

    // Jalankan pertama kali
    progress.style.transition = 'width 3000ms linear';
    progress.style.width = '100%';
    
    // Interval 3 Detik (3000ms)
    setInterval(nextSlide, 3000);
</script>

    <section class="py-16 bg-slate-50">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <div class="lg:w-8/12">
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-slate-800">Artikel Terbaru</h3>
                    <div class="w-16 h-1 bg-orange-500 mt-1"></div>
                </div>

                <div class="space-y-10">
                    <div class="flex flex-col md:flex-row gap-6 group cursor-pointer">
                        <div class="md:w-1/3 h-48 overflow-hidden rounded-xl shadow-sm">
                            <img src="https://via.placeholder.com/400x300" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="md:w-2/3 space-y-3">
                            <div class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-wider">
                                <span class="text-orange-500">📅 10 Desember 2025</span>
                                <span class="px-2 py-0.5 border border-slate-300 rounded text-slate-500">Berita</span>
                            </div>
                            <h4 class="text-xl font-bold text-slate-800 group-hover:text-emerald-700 transition leading-tight">
                                Tausiyah Kiai Qoyyum Menggema di Haul Akbar: Mengurai Makna Bahagia ala Ulama Pewaris Cahaya
                            </h4>
                            <p class="text-sm text-slate-500 leading-relaxed line-clamp-2">
                                Suasana pagi itu, Gelora Ibrahimy di Pondok Pesantren Kunuuzul Imam kauman diselimuti suasana yang khidmat...
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row gap-6 group cursor-pointer">
                        <div class="md:w-1/3 h-48 overflow-hidden rounded-xl shadow-sm">
                            <img src="https://via.placeholder.com/400x300" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="md:w-2/3 space-y-3">
                            <div class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-wider">
                                <span class="text-orange-500">📅 07 Desember 2025</span>
                                <span class="px-2 py-0.5 border border-slate-300 rounded text-slate-500">Berita</span>
                            </div>
                            <h4 class="text-xl font-bold text-slate-800 group-hover:text-emerald-700 transition leading-tight">
                                K.H Muhibbul Aman Aly, Besuk Pasuruan: Merawat Khazanah Kitab, Menghidupkan Napas Peradaban
                            </h4>
                            <p class="text-sm text-slate-500 leading-relaxed line-clamp-2">
                                Di tengah ratusan santri yang menanti detik-detik penuh haru dan keikhlasan, Kiai Muhibbul Aman tampak duduk tenang...
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row gap-6 group cursor-pointer">
                        <div class="md:w-1/3 h-48 overflow-hidden rounded-xl shadow-sm">
                            <img src="https://via.placeholder.com/400x300" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="md:w-2/3 space-y-3">
                            <div class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-wider">
                                <span class="text-orange-500">📅 19 November 2025</span>
                                <span class="px-2 py-0.5 border border-slate-300 rounded text-slate-500">Berita</span>
                            </div>
                            <h4 class="text-xl font-bold text-slate-800 group-hover:text-emerald-700 transition leading-tight">
                                Syawariqul Anwar di Waktu Istimewa | Pesantren Kauman
                            </h4>
                            <p class="text-sm text-slate-500 leading-relaxed line-clamp-2">
                                Tradisi wiridan yang diteladankan murabbi ruhina KH. Ahmad Syaifi Faroidh menjadi bagian ikhtiar maksimal...
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:w-4/12">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm sticky top-24">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-slate-800">Rekomendasi</h3>
                        <div class="w-12 h-1 bg-orange-500 mt-1"></div>
                    </div>

                    <div class="space-y-6">
                        <div class="flex gap-4 group cursor-pointer items-start border-b border-slate-50 pb-4">
                            <div class="flex-1">
                                <h5 class="text-[13px] font-bold text-slate-800 leading-snug group-hover:text-emerald-700 transition line-clamp-2">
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

                        <div class="flex gap-4 group cursor-pointer items-start border-b border-slate-50 pb-4">
                            <div class="flex-1">
                                <h5 class="text-[13px] font-bold text-slate-800 leading-snug group-hover:text-emerald-700 transition line-clamp-2">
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

                        <div class="flex gap-4 group cursor-pointer items-start border-b border-slate-50 pb-4">
                            <div class="flex-1">
                                <h5 class="text-[13px] font-bold text-slate-800 leading-snug group-hover:text-emerald-700 transition line-clamp-2">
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
</section>


    <section id="berita-prestasi" class="py-12 bg-white">
    <div class="container mx-auto px-4">
        
        <div class="mb-8">
            <h3 class="text-2xl font-bold text-slate-800">Berita & Prestasi</h3>
            <div class="w-16 h-1 bg-orange-500 mt-1"></div>
        </div>

        <div class="flex flex-col lg:flex-row gap-10">
            
            <div class="lg:w-7/12 group cursor-pointer">
                <div class="relative overflow-hidden rounded-xl mb-6 shadow-md">
                    <img src="https://via.placeholder.com/800x500" alt="Berita Utama" class="w-full h-auto transform group-hover:scale-105 transition duration-700">
                </div>
                <div class="space-y-3">
                    <p class="text-xs text-slate-400 font-medium">21/12/2025</p>
                    <h4 class="text-2xl font-bold text-slate-800 group-hover:text-emerald-700 transition">
                        Jaga Standar Mutu Internasional, PP Kunuuzul Imam Gelar Bimtek Surveilans ISO 21001:2018
                    </h4>
                    <p class="text-sm text-slate-500 leading-relaxed line-clamp-2">
                        Pondok Pesantren terus berupaya meningkatkan kualitas manajemen pendidikan dengan melakukan sertifikasi internasional untuk menjamin mutu santri...
                    </p>
                </div>
            </div>

            <div class="lg:w-5/12 space-y-6">
                
                <div class="flex gap-4 group cursor-pointer border-b border-slate-100 pb-5">
                    <div class="w-24 h-20 flex-shrink-0 overflow-hidden rounded-lg shadow-sm">
                        <img src="https://via.placeholder.com/150x150" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="space-y-1">
                        <p class="text-[10px] text-slate-400 font-bold">18/12/2025</p>
                        <h5 class="text-sm font-bold text-slate-800 group-hover:text-emerald-700 transition leading-snug line-clamp-2">
                            Kiai Rizal: Taat Pemimpin Sah adalah Perintah Agama, Selama dalam Kebenaran
                        </h5>
                    </div>
                </div>

                <div class="flex gap-4 group cursor-pointer border-b border-slate-100 pb-5">
                    <div class="w-24 h-20 flex-shrink-0 overflow-hidden rounded-lg shadow-sm">
                        <img src="https://via.placeholder.com/150x150" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="space-y-1">
                        <p class="text-[10px] text-slate-400 font-bold">16/12/2025</p>
                        <h5 class="text-sm font-bold text-slate-800 group-hover:text-emerald-700 transition leading-snug line-clamp-2">
                            Demi Perbaikan Mutu, Pengurus Ponpes Ibnu Khaldun Besuki Studi Tiru ke Nurul Jadid
                        </h5>
                    </div>
                </div>

                <div class="flex gap-4 group cursor-pointer border-b border-slate-100 pb-5">
                    <div class="w-24 h-20 flex-shrink-0 overflow-hidden rounded-lg shadow-sm">
                        <img src="https://via.placeholder.com/150x150" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="space-y-1">
                        <p class="text-[10px] text-slate-400 font-bold">10/12/2025</p>
                        <h5 class="text-sm font-bold text-slate-800 group-hover:text-emerald-700 transition leading-snug line-clamp-2">
                            Santri Kelas Akhir Ikuti Workshop Beasiswa Luar Negeri
                        </h5>
                    </div>
                </div>

                <div class="flex gap-4 group cursor-pointer pb-2">
                    <div class="w-24 h-20 flex-shrink-0 overflow-hidden rounded-lg shadow-sm">
                        <img src="https://via.placeholder.com/150x150" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="space-y-1">
                        <p class="text-[10px] text-slate-400 font-bold">04/12/2025</p>
                        <h5 class="text-sm font-bold text-slate-800 group-hover:text-emerald-700 transition leading-snug line-clamp-2">
                            Santri Adalah Kelas Kader Islam, Berikut Ulasan Kiai Zuhri Zaini
                        </h5>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

    <section id="santri-alumni" class="py-12 bg-slate-50">
    <div class="container mx-auto px-4">
        
        <div class="mb-8">
            <h3 class="text-2xl font-bold text-slate-800">Santri & Alumni</h3>
            <div class="w-16 h-1 bg-orange-500 mt-1"></div>
        </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-5 group relative overflow-hidden rounded-3xl h-[550px]">
                    <img src="https://via.placeholder.com/600x800" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-1000" alt="Alumni">
                    <div class="absolute inset-0 bg-emerald-950/40 group-hover:bg-transparent transition"></div>
                    <div class="absolute bottom-10 left-10 text-white p-6 border-l-2 border-amber-500 bg-emerald-950/20 backdrop-blur-sm">
                        <h4 class="text-3xl font-bold font-tradisi italic">Satu Sanad,<br>Satu Khidmah</h4>
                        <p class="mt-2 text-xs opacity-80 italic font-light tracking-widest uppercase">Jejaring Lulusan Lintas Generasi</p>
                    </div>
                </div>
                <div class="lg:col-span-7 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col p-4 bg-slate-50 dark:bg-emerald-900 rounded-2xl border border-slate-100 dark:border-emerald-800">
                        <img src="https://via.placeholder.com/400x200" class="w-full h-28 object-cover rounded-xl mb-4 grayscale hover:grayscale-0 transition">
                        <h5 class="font-bold text-xs uppercase tracking-widest text-emerald-900 dark:text-amber-300">Kiprah Dakwah</h5>
                        <p class="text-[10px] opacity-70 italic mt-2 leading-relaxed">Alumni berperan aktif mengasuh majelis ilmu dan menjadi tokoh teladan di tengah masyarakat.</p>
                    </div>
                    <div class="flex flex-col p-4 bg-slate-50 dark:bg-emerald-900 rounded-2xl border border-slate-100 dark:border-emerald-800">
                        <img src="https://via.placeholder.com/400x200" class="w-full h-28 object-cover rounded-xl mb-4 grayscale hover:grayscale-0 transition">
                        <h5 class="font-bold text-xs uppercase tracking-widest text-emerald-900 dark:text-amber-300">Santripreneur</h5>
                        <p class="text-[10px] opacity-70 italic mt-2 leading-relaxed">Membangun kemandirian ekonomi umat melalui jaringan bisnis yang berlandaskan keberkahan.</p>
                    </div>
                    <div class="flex flex-col p-4 bg-slate-50 dark:bg-emerald-900 rounded-2xl border border-slate-100 dark:border-emerald-800">
                        <img src="https://via.placeholder.com/400x200" class="w-full h-28 object-cover rounded-xl mb-4 grayscale hover:grayscale-0 transition">
                        <h5 class="font-bold text-xs uppercase tracking-widest text-emerald-900 dark:text-amber-300">Khidmah Sosial</h5>
                        <p class="text-[10px] opacity-70 italic mt-2 leading-relaxed">Dedikasi lulusan dalam berbagai aksi kemanusiaan dan pembangunan sosial kemasyarakatan.</p>
                    </div>
                    <div class="flex flex-col p-4 bg-slate-50 dark:bg-emerald-900 rounded-2xl border border-slate-100 dark:border-emerald-800">
                        <img src="https://via.placeholder.com/400x200" class="w-full h-28 object-cover rounded-xl mb-4 grayscale hover:grayscale-0 transition">
                        <h5 class="font-bold text-xs uppercase tracking-widest text-emerald-900 dark:text-amber-300">Akademisi Salaf</h5>
                        <p class="text-[10px] opacity-70 italic mt-2 leading-relaxed">Melanjutkan estafet keilmuan ulama terdahulu sebagai pengajar di berbagai institusi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-10">
            
            <div class="lg:w-8/12">
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-slate-800">Taujihat Majelis Keluarga</h3>
                    <div class="w-16 h-1 bg-orange-500 mt-1"></div>
                </div>

                <div class="group cursor-pointer mb-8">
                    <div class="relative overflow-hidden rounded-2xl mb-4 h-[400px] shadow-md">
                        <img src="https://via.placeholder.com/1200x600" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    </div>
                    <div class="space-y-2">
                        <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Maklumat</span>
                        <h4 class="text-2xl font-bold text-slate-800 leading-tight group-hover:text-emerald-700 transition">
                            Taujihat Sekretaris Majelis Keluarga Pondok Pesantren Scoobidoo; Gus Rizal untuk Para Guru
                        </h4>
                        <p class="text-[11px] text-slate-400 font-medium uppercase mt-2">Redaksi Kauman.com • 4 Tahun Ago</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex gap-4 group cursor-pointer border-t pt-6 border-slate-100">
                        <div class="w-24 h-24 flex-shrink-0 rounded-xl overflow-hidden">
                            <img src="https://via.placeholder.com/150" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="space-y-1">
                            <h5 class="text-sm font-bold text-slate-800 leading-tight group-hover:text-emerald-700 transition">
                                Gus Rizal; Santri Tidak Pernah Mengkhianati NKRI 
                            </h5>
                            <p class="text-[9px] text-slate-400 font-bold uppercase mt-2">8 Hours Ago</p>
                        </div>
                    </div>

                    <div class="flex gap-4 group cursor-pointer border-t pt-6 border-slate-100">
                        <div class="w-24 h-24 flex-shrink-0 rounded-xl overflow-hidden">
                            <img src="https://via.placeholder.com/150" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="space-y-1">
                            <h5 class="text-sm font-bold text-slate-800 leading-tight group-hover:text-emerald-700 transition">
                                Taujihat Majelis Keluarga: Santri Mencintai Santriwati Indonesia
                            </h5>
                            <p class="text-[9px] text-slate-400 font-bold uppercase mt-2">8 Tahun Ago</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:w-4/12">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm sticky top-24">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-slate-800">Maklumat</h3>
                        <div class="w-12 h-1 bg-orange-500 mt-1"></div>
                    </div>

                    <div class="space-y-6">
                        <div class="flex gap-4 group cursor-pointer items-start border-b border-slate-50 pb-4">
                            <div class="flex-1">
                                <h5 class="text-[13px] font-bold text-slate-800 leading-snug group-hover:text-emerald-700 transition">
                                    Prosedur dan Waktu Berkunjung Libur Maulid Santri
                                </h5>
                                <div class="flex justify-between items-center mt-2">
                                    <span class="text-[9px] text-slate-400 font-medium">📅 06 Okt 2022</span>
                                    <span class="text-[9px] text-slate-400 font-bold uppercase">Penting</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 rounded-lg overflow-hidden flex-shrink-0">
                                <img src="https://via.placeholder.com/100" class="w-full h-full object-cover">
                            </div>
                        </div>

                        <div class="flex gap-4 group cursor-pointer items-start border-b border-slate-50 pb-4">
                            <div class="flex-1">
                                <h5 class="text-[13px] font-bold text-slate-800 leading-snug group-hover:text-emerald-700 transition">
                                    Keputusan Penetapan Awal Dzul Hijjah 1446 H
                                </h5>
                                <div class="flex justify-between items-center mt-2">
                                    <span class="text-[9px] text-slate-400 font-medium">📅 04 Jul 2022</span>
                                    <span class="text-[9px] text-slate-400 font-bold uppercase">Pengumuman</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 rounded-lg overflow-hidden flex-shrink-0">
                                <img src="https://via.placeholder.com/100" class="w-full h-full object-cover">
                            </div>
                        </div>

                        <div class="flex gap-4 group cursor-pointer items-start">
                            <div class="flex-1">
                                <h5 class="text-[13px] font-bold text-slate-800 leading-snug group-hover:text-emerald-700 transition">
                                    Informasi Kedatangan Santri Baru Gelombang II
                                </h5>
                                <div class="flex justify-between items-center mt-2">
                                    <span class="text-[9px] text-slate-400 font-medium">📅 22 Jun 2022</span>
                                    <span class="text-[9px] text-slate-400 font-bold uppercase">PSB</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 rounded-lg overflow-hidden flex-shrink-0">
                                <img src="https://via.placeholder.com/100" class="w-full h-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

    <footer class="bg-emerald-950 dark:bg-black text-emerald-100 py-12 border-t border-emerald-800 font-sans">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 mb-12 items-start">
            
            <div class="space-y-5">
                <h4 class="text-white font-bold text-xs tracking-[0.2em] uppercase flex items-center gap-2">
                    <span class="w-1 h-4 bg-amber-500 rounded-full"></span>
                    Lokasi Pondok
                </h4>
                <div class="grid grid-cols-2 gap-6 pl-3">
                    <div class="space-y-2">
                        <p class="text-[10px] font-bold text-amber-500 uppercase tracking-wider">Asrama 1</p>
                        <p class="text-[11px] opacity-60 leading-relaxed">
                            Jl. Pesantren No. 01, Dusun Krajan, Desa Makmur.
                        </p>
                    </div>
                    <div class="space-y-2 border-l border-white/10 pl-5">
                        <p class="text-[10px] font-bold text-amber-500 uppercase tracking-wider">Asrama 2</p>
                        <p class="text-[11px] opacity-60 leading-relaxed">
                            Kec. Santri, Kab. Pesantren, Jawa Timur.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-5">
                <h4 class="text-white font-bold text-xs tracking-[0.2em] uppercase flex items-center gap-2">
                    <span class="w-1 h-4 bg-amber-500 rounded-full"></span>
                    Lembaga Pendidikan
                </h4>
                <ul class="text-[11px] space-y-3 opacity-60 pl-3 italic leading-snug">
                    <li class="flex items-start gap-2 hover:text-amber-400 transition-colors cursor-default">
                        <span>•</span> Madrasah Diniyah Tashwirul Afkar
                    </li>
                    <li class="flex items-start gap-2 hover:text-amber-400 transition-colors cursor-default">
                        <span>•</span> SMP Kunuuzul Imam Kauman
                    </li>
                    <li class="flex items-start gap-2 hover:text-amber-400 transition-colors cursor-default">
                        <span>•</span> MA Kunuuzul Imam Kauman
                    </li>
                </ul>
            </div>

            <div class="space-y-5">
                <h4 class="text-white font-bold text-xs tracking-[0.2em] uppercase flex items-center gap-2">
                    <span class="w-1 h-4 bg-amber-500 rounded-full"></span>
                    Media Dakwah
                </h4>
                <div class="flex flex-wrap gap-3 pl-3">
                    <a href="www.youtube.com/@pp.kunuuzulimamkauman7046" class="group w-9 h-9 bg-white/5 hover:bg-[#FF0000] rounded-lg flex items-center justify-center transition-all duration-300 border border-white/10">
                        <svg class="w-4 h-4 fill-current text-white group-hover:scale-110 transition-transform" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                    <a href="https://www.tiktok.com/@pp.kunuuzulimamkauman?_r=1&_t=ZS-92bUUCEiPbw" class="group w-9 h-9 bg-white/5 hover:bg-black rounded-lg flex items-center justify-center transition-all duration-300 border border-white/10">
                        <svg class="w-4 h-4 fill-current text-white group-hover:scale-110 transition-transform" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.17-2.86-.6-4.12-1.31a8.15 8.15 0 0 1-1.33-.95c-.01.88-.01 1.75-.01 2.63-.01 2.35-.16 4.59-1.26 6.55-.91 1.64-2.3 3.03-3.9 3.88-1.61.85-3.41 1.25-5.23 1.25-1.92 0-3.84-.45-5.52-1.4a9.12 9.12 0 0 1-3.63-4.12C.16 14.65-.1 12.56.02 10.45c.16-2.22 1-4.38 2.5-6.04 1.62-1.8 3.97-2.9 6.36-2.83.08 0 .16 0 .24.01V5.5c-1.18-.08-2.42.19-3.41.87-1 0.69-1.68 1.83-1.83 3.02-.2 1.58.17 3.26 1.05 4.56.88 1.3 2.3 2.21 3.83 2.45 1.55.24 3.2-.06 4.5-.94 1.32-.88 2.11-2.38 2.21-3.95.05-2.35.02-4.7.02-7.05v-.4z"/></svg>
                    </a>
                    <a href="#" class="group w-9 h-9 bg-white/5 hover:bg-[#E1306C] rounded-lg flex items-center justify-center transition-all duration-300 border border-white/10">
                        <svg class="w-4 h-4 fill-current text-white group-hover:scale-110 transition-transform" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="#" class="group w-9 h-9 bg-white/5 hover:bg-black rounded-lg flex items-center justify-center transition-all duration-300 border border-white/10">
                        <svg class="w-4 h-4 fill-current text-white group-hover:scale-110 transition-transform" viewBox="0 0 24 24"><path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm3.323 16.591c-.496.398-1.144.598-1.944.598-1.488 0-2.482-.693-2.982-2.079h-.04c-.475 1.386-1.42 2.079-2.836 2.079-1.103 0-1.939-.328-2.508-.984-.57-.656-.855-1.503-.855-2.541 0-1.077.307-1.928.922-2.553.615-.625 1.554-.938 2.816-.938 1.157 0 2.051.272 2.682.817l.08-.184c.123-.332.184-.666.184-1.002 0-.492-.128-.869-.385-1.13-.257-.261-.63-.392-1.121-.392-.373 0-.702.083-.986.248-.284.166-.464.442-.54.828l-1.684-.241c.214-.855.626-1.505 1.236-1.948.61-.443 1.385-.664 2.325-.664 1.056 0 1.868.272 2.436.817.568.545.852 1.341.852 2.388v4.204c0 .546.12.915.361 1.107.241.192.576.288 1.005.288.386 0 .684-.085.895-.254l.583 1.332zm-5.071-3.328c-.535-.418-1.142-.627-1.822-.627-.668 0-1.168.167-1.5.5-.332.334-.498.784-.498 1.35 0 .521.146.919.438 1.192.292.273.708.41 1.248.41.681 0 1.199-.199 1.555-.598.356-.399.534-.963.534-1.693v-.534z"/></svg>
                    </a>
                    <a href="#" class="group w-9 h-9 bg-white/5 hover:bg-[#1877F2] rounded-lg flex items-center justify-center transition-all duration-300 border border-white/10">
                        <svg class="w-4 h-4 fill-current text-white group-hover:scale-110 transition-transform" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.324v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="border-t border-emerald-900/50 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-[9px] tracking-[0.1em] opacity-40 uppercase font-bold">© 2025 PP. KUNUUZUL IMAM KAUMAN — KHIDMAH ILMIAH & AMALIAH</p>
            <div class="flex gap-4 text-[8px] opacity-40 uppercase tracking-widest">
                <a href="#" class="hover:text-amber-400 transition">Kebijakan Privasi</a>
                <span class="opacity-20">|</span>
                <a href="#" class="hover:text-amber-400 transition">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>

    <div class="fixed bottom-6 left-6 z-[100]">
    <a href="https://wa.me/628123456789" target="_blank" 
       class="w-8 h-8 bg-[#25D366] text-white rounded-lg shadow-md flex items-center justify-center hover:scale-110 transition duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
            <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.96L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
        </svg>
    </a>
</div>

<div class="fixed bottom-6 right-6 flex flex-col items-center gap-2 z-[100]">
    
    <button id="back-to-top" 
            class="w-7 h-7 bg-slate-800 text-white rounded shadow-sm flex items-center justify-center hover:bg-emerald-600 transition opacity-0 pointer-events-none">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 15l7-7 7 7" />
        </svg>
    </button>

    <button id="dark-mode-toggle" 
            class="w-7 h-7 bg-white dark:bg-emerald-900 text-slate-800 dark:text-white rounded shadow-sm flex items-center justify-center hover:bg-slate-100 transition border border-slate-200 dark:border-emerald-700">
        <svg id="icon-moon" xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646" />
        </svg>
        <svg id="icon-sun" xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
        </svg>
    </button>

</div>

<script>
    // 1. Back To Top Logic
    const backToTop = document.getElementById('back-to-top');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 400) {
            backToTop.classList.remove('translate-y-20', 'opacity-0', 'pointer-events-none');
        } else {
            backToTop.classList.add('translate-y-20', 'opacity-0', 'pointer-events-none');
        }
    });

    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // 2. Dark Mode Logic
    const themeBtn = document.getElementById('dark-mode-toggle');
    const iconMoon = document.getElementById('icon-moon');
    const iconSun = document.getElementById('icon-sun');

    themeBtn.addEventListener('click', () => {
        document.documentElement.classList.toggle('dark');
        iconMoon.classList.toggle('hidden');
        iconSun.classList.toggle('hidden');
        
        // Simpan preferensi ke local storage
        if (document.documentElement.classList.contains('dark')) {
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }
    });

    // Cek tema saat halaman dimuat
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.classList.add('dark');
        iconMoon.classList.add('hidden');
        iconSun.classList.remove('hidden');
    }
</script>

<script>
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-reveal');
                observer.unobserve(entry.target); // Hanya jalan sekali
            }
        });
    }, { threshold: 0.1 });

    // Jalankan pada elemen yang diinginkan
    document.querySelectorAll('section, footer, .nav-item').forEach(el => {
        el.style.opacity = "0"; // Sembunyikan awal
        observer.observe(el);
    });
</script>

<style>
    /* CSS Tambahan untuk Dark Mode Sederhana */
    .dark body { background-color: #0f172a; color: #f8fafc; }
    .dark .bg-white { background-color: #1e293b !important; color: #f8fafc !important; }
    .dark .text-slate-800, .dark .text-slate-900 { color: #f1f5f9 !important; }
    .dark .border-slate-200 { border-color: #334155 !important; }
    .dark .bg-slate-50 { background-color: #0f172a !important; }
</style>
    
</body>
</html>