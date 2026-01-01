<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel Islami - KIK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Amiri:wght@700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-arabic { font-family: 'Amiri', serif; }
        .glass-card { 
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .hero-gradient {
            background: radial-gradient(circle at top right, #064e3b, #022c22);
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-[#022c22]">

    <header class="hero-gradient relative py-16 overflow-hidden border-b border-amber-500/30">
        <div class="absolute right-[-5%] top-[-10%] font-arabic text-[15vw] text-amber-500/10 rotate-12 pointer-events-none">مقالات</div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-3xl">
                <nav class="flex items-center gap-2 mb-6 text-[10px] font-bold tracking-widest uppercase">
                    <a href="/" class="text-amber-500 hover:text-white transition">Home</a>
                    <span class="text-white/20">/</span>
                    <span class="text-white/60">Rubrik</span>
                </nav>
                <h1 class="text-4xl md:text-5xl font-extrabold text-white uppercase tracking-tighter mb-4 leading-none">
                    Khazanah <span class="text-amber-500 italic">Literasi</span> Islami
                </h1>
                <p class="text-emerald-100/60 text-sm md:text-base max-w-xl leading-relaxed">
                    Kumpulan buah pikiran, kajian kitab, dan nasehat bijak dari para Masyayikh serta Asatidz Pondok Pesantren Kunuuzul Imam.
                </p>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-8">
                <div class="group relative overflow-hidden rounded-[2.5rem] bg-emerald-900 shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1585036156171-384164a8c675?auto=format&fit=crop&q=80" 
                         class="w-full h-[400px] object-cover opacity-60 group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-emerald-950 via-emerald-950/40 to-transparent p-8 md:p-12 flex flex-col justify-end">
                        <span class="bg-amber-500 text-white w-fit px-4 py-1 rounded-full text-[9px] font-bold uppercase tracking-widest mb-4">Pilihan Redaksi</span>
                        <h2 class="text-2xl md:text-3xl font-bold text-white uppercase tracking-tight mb-4 leading-tight group-hover:text-amber-400 transition">
                            Urgensi Menjaga Sanad Keilmuan di Tengah Banjir Informasi Digital
                        </h2>
                        <div class="flex items-center gap-4 text-[10px] font-bold text-emerald-200 uppercase tracking-widest">
                            <span>Oleh: KH. Ahmad Dahlan</span>
                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                            <span>Desember 2025</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12">
                    <article class="bg-white dark:bg-emerald-900/20 border border-gray-100 dark:border-white/5 p-6 rounded-[2rem] hover:shadow-xl transition">
                        <div class="h-40 rounded-2xl overflow-hidden mb-5">
                            <img src="https://images.unsplash.com/photo-1540317580114-ed684c15ffcc?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
                        </div>
                        <h3 class="text-lg font-bold text-emerald-900 dark:text-white uppercase tracking-tight mb-3">Tazkiyatun Nafs: Membersihkan Hati dengan Dzikir</h3>
                        <p class="text-xs text-slate-500 dark:text-emerald-100/40 leading-relaxed line-clamp-2 mb-4">Langkah-langkah praktis dalam menata hati agar tetap tenang menghadapi ujian hidup...</p>
                        <a href="#" class="text-[9px] font-black text-amber-600 uppercase tracking-widest border-b-2 border-amber-500/20 pb-1 hover:border-amber-500 transition">Selengkapnya</a>
                    </article>

                    <article class="bg-white dark:bg-emerald-900/20 border border-gray-100 dark:border-white/5 p-6 rounded-[2rem] hover:shadow-xl transition">
                        <div class="h-40 rounded-2xl overflow-hidden mb-5">
                            <img src="https://images.unsplash.com/photo-1504711432869-efd597cdd042?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
                        </div>
                        <h3 class="text-lg font-bold text-emerald-900 dark:text-white uppercase tracking-tight mb-3">Fiqih Muamalah: Hukum Belanja Online</h3>
                        <p class="text-xs text-slate-500 dark:text-emerald-100/40 leading-relaxed line-clamp-2 mb-4">Tinjauan syariah terhadap sistem pembayaran paylater dan e-wallet...</p>
                        <a href="#" class="text-[9px] font-black text-amber-600 uppercase tracking-widest border-b-2 border-amber-500/20 pb-1 hover:border-amber-500 transition">Selengkapnya</a>
                    </article>
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-8">
                <div class="bg-emerald-900 rounded-[2rem] p-8 relative overflow-hidden shadow-2xl border border-amber-500/20">
                    <h4 class="text-amber-500 font-bold text-xs uppercase tracking-[0.2em] mb-4">Kategori</h4>
                    <ul class="space-y-3">
                        <li class="flex justify-between items-center text-xs text-white/80 border-b border-white/5 pb-2 hover:text-amber-400 cursor-pointer uppercase font-bold tracking-tighter">
                            <span>Tafsir & Hadits</span>
                            <span class="bg-white/10 px-2 py-0.5 rounded text-[8px]">12</span>
                        </li>
                        <li class="flex justify-between items-center text-xs text-white/80 border-b border-white/5 pb-2 hover:text-amber-400 cursor-pointer uppercase font-bold tracking-tighter">
                            <span>Fikih Kontemporer</span>
                            <span class="bg-white/10 px-2 py-0.5 rounded text-[8px]">08</span>
                        </li>
                        <li class="flex justify-between items-center text-xs text-white/80 border-b border-white/5 pb-2 hover:text-amber-400 cursor-pointer uppercase font-bold tracking-tighter">
                            <span>Akhlak & Tasawuf</span>
                            <span class="bg-white/10 px-2 py-0.5 rounded text-[8px]">15</span>
                        </li>
                    </ul>
                </div>

                <div class="p-8 rounded-[2rem] border border-gray-200 dark:border-white/5">
                    <h4 class="text-emerald-900 dark:text-white font-bold text-xs uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
                        Pesan Hikmah <span class="h-px bg-amber-500 flex-1 opacity-20"></span>
                    </h4>
                    <p class="font-arabic text-2xl text-emerald-800 dark:text-amber-500 leading-relaxed text-center">"العلم بلا عمل كالشجر بلا ثمر"</p>
                    <p class="text-[10px] text-center text-slate-400 mt-4 uppercase tracking-widest">Ilmu tanpa amal ibarat pohon tanpa buah.</p>
                </div>
            </aside>

        </div>
    </main>

    <footer class="py-12 border-t border-gray-200 dark:border-white/5 text-center">
        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.4em]">Kunuuzul Imam Kauman &copy; 2025</p>
    </footer>

</body>
</html>