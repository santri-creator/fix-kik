<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kabar Kauman - Premium Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Amiri:wght@700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #fdfdfd;
            background-image: url("https://www.transparenttextures.com/patterns/pinstriped-suit.png"); /* Tekstur halus agar tidak polos */
        }
        .font-arabic { font-family: 'Amiri', serif; }
        .luxury-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(16, 185, 129, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .luxury-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(6, 78, 59, 0.1);
            border-color: #f59e0b;
        }
        .header-bg {
            background: linear-gradient(to right, #064e3b, #022c22);
        }
    </style>
</head>
<body class="text-emerald-950">

    <header class="header-bg py-14 relative overflow-hidden">
        <div class="absolute right-0 top-0 font-arabic text-[12vw] text-white/5 pointer-events-none">اخبار</div>
        
        <div class="container mx-auto px-6 relative z-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="h-[2px] w-8 bg-amber-500"></span>
                    <span class="text-amber-500 text-[10px] font-bold tracking-[0.4em] uppercase">Warta Santri</span>
                </div>
                <h1 class="text-4xl font-extrabold text-white tracking-tighter uppercase">Kabar <span class="text-amber-500">Kauman</span></h1>
            </div>
            <p class="text-emerald-100/50 text-xs max-w-xs leading-relaxed italic border-l border-amber-500/30 pl-4">
                Menyajikan dinamika kehidupan, kreativitas, dan cerita hangat dari sudut Pesantren KIK.
            </p>
        </div>
    </header>

    <main class="container mx-auto px-6 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-7 space-y-12">
                <article class="group relative bg-white dark:bg-emerald-900/10 rounded-[3rem] overflow-hidden border border-gray-100 dark:border-white/5 shadow-sm hover:shadow-2xl transition-all duration-500">
                    <div class="relative h-[450px] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1540317580114-ed684c15ffcc?auto=format&fit=crop&q=80" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-1000">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950 via-transparent to-transparent opacity-90"></div>
                        <div class="absolute bottom-10 left-10 right-10">
                            <span class="text-[9px] font-black text-amber-500 uppercase tracking-[0.3em] mb-4 block">Liputan Utama</span>
                            <h2 class="text-3xl font-bold text-white uppercase tracking-tighter leading-none mb-4 group-hover:text-amber-400 transition">
                                Gema Shalawat di Lorong Kauman: Tradisi yang Tak Pernah Padam
                            </h2>
                            <p class="text-emerald-100/70 text-sm leading-relaxed max-w-xl line-clamp-2">
                                Menelusuri kehangatan malam Jumat di Pesantren KIK, di mana setiap sudut asrama bergetar dengan lantunan pujian kepada Baginda Nabi...
                            </p>
                        </div>
                    </div>
                </article>

                <div class="grid grid-cols-1 gap-8">
                    <article class="flex flex-col md:flex-row gap-8 items-center group p-4 rounded-[2.5rem] hover:bg-white dark:hover:bg-emerald-900/20 transition">
                        <div class="w-full md:w-56 h-48 rounded-[2rem] overflow-hidden flex-shrink-0 shadow-lg">
                            <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="flex-1">
                            <span class="text-[9px] font-bold text-amber-600 uppercase tracking-widest mb-2 block">Dinamika Santri</span>
                            <h3 class="text-xl font-bold text-emerald-900 dark:text-white uppercase tracking-tight mb-3">Dapur Santri: Seni Berbagi di Tengah Kesederhanaan</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed mb-4 line-clamp-2">Cerita di balik layar piket dapur yang melatih kesabaran dan kerjasama tim antar kamar...</p>
                            <a href="#" class="text-[10px] font-bold text-emerald-900 dark:text-amber-500 uppercase tracking-widest border-b-2 border-amber-500/20 pb-1">Baca Cerita →</a>
                        </div>
                    </article>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-8">
                <div class="bg-emerald-950 rounded-[3rem] p-10 text-white relative overflow-hidden shadow-2xl">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
                    <h4 class="text-amber-500 font-black text-[10px] uppercase tracking-[0.4em] mb-8 flex items-center gap-4">
                        Populer <span class="h-px bg-amber-500/30 flex-1"></span>
                    </h4>
                    <div class="space-y-8">
                        <div class="group cursor-pointer">
                            <span class="text-amber-500 font-bold text-[10px] mb-2 block">#01 Cerita Kauman</span>
                            <h5 class="text-sm font-bold uppercase tracking-tight leading-snug group-hover:text-amber-400 transition">
                                Menjadi Santri di Era Digital: Tantangan Menjaga Pandangan
                            </h5>
                        </div>
                        <div class="group cursor-pointer">
                            <span class="text-amber-500 font-bold text-[10px] mb-2 block">#02 Prestasi</span>
                            <h5 class="text-sm font-bold uppercase tracking-tight leading-snug group-hover:text-amber-400 transition">
                                Hafal 30 Juz dalam 10 Bulan: Rahasia Zaidan Menjaga Fokus
                            </h5>
                        </div>
                        <div class="group cursor-pointer">
                            <span class="text-amber-500 font-bold text-[10px] mb-2 block">#03 Alumni</span>
                            <h5 class="text-sm font-bold uppercase tracking-tight leading-snug group-hover:text-amber-400 transition">
                                Jejak Alumni KIK di Universitas Al-Azhar Kairo
                            </h5>
                        </div>
                    </div>
                </div>

                <div class="border-2 border-dashed border-emerald-100 dark:border-emerald-900/50 rounded-[3rem] p-10 text-center">
                    <p class="font-arabic text-3xl text-emerald-900 dark:text-amber-500 mb-4 italic">"البركة في الجماعة"</p>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-relaxed">
                        Keberkahan ada dalam kebersamaan.<br>Mari jaga ukhuwah di bumi Kauman.
                    </p>
                </div>
            </div>

        </div>
    </main>

    <footer class="py-12 text-center">
        <div class="h-px w-20 bg-amber-500 mx-auto mb-6 opacity-30"></div>
        <p class="text-[10px] font-bold text-emerald-900/30 uppercase tracking-[0.5em]">Kunuuzul Imam Kauman &copy; 2025</p>
    </footer>

</body>
</html>