<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi Syariah - Pesantren KIK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Amiri:wght@700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fdfdfd; }
        .font-arabic { font-family: 'Amiri', serif; }
        .consult-gradient { background: linear-gradient(135deg, #064e3b, #022c22); }
        .form-input { 
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .form-input:focus { 
            border-color: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
            outline: none;
        }
    </style>
</head>
<body>

    <header class="consult-gradient relative py-20 overflow-hidden border-b border-amber-500/30">
        <div class="absolute right-[-2%] top-0 font-arabic text-[15vw] text-white/5 pointer-events-none uppercase">استشارة</div>
        <div class="container mx-auto px-6 relative z-10 text-center">
            <span class="text-amber-500 text-[10px] font-bold tracking-[0.5em] uppercase block mb-4">Layanan Dakwah & Sosial</span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white uppercase tracking-tighter mb-6">Konsultasi <span class="text-amber-500">Syariah</span></h1>
            <p class="text-emerald-100/60 text-sm md:text-base max-w-2xl mx-auto leading-relaxed">
                Ruang tanya jawab seputar hukum Islam, keluarga, dan problematika umat yang dijawab langsung oleh Dewan Masyayikh Pesantren Kunuuzul Imam.
            </p>
        </div>
    </header>

    <main class="container mx-auto px-6 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            
            <div class="lg:col-span-7">
                <div class="bg-white p-10 rounded-[3rem] shadow-sm border border-gray-100">
                    <h2 class="text-2xl font-bold text-emerald-900 uppercase tracking-tight mb-8 flex items-center gap-3">
                        Kirim Pertanyaan <span class="h-px bg-emerald-100 flex-1"></span>
                    </h2>
                    
                    <form action="#" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2 block">Nama Lengkap</label>
                                <input type="text" class="form-input w-full px-5 py-3 rounded-2xl text-sm" placeholder="Masukkan nama Anda...">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2 block">Email / WhatsApp</label>
                                <input type="text" class="form-input w-full px-5 py-3 rounded-2xl text-sm" placeholder="Untuk menerima jawaban...">
                            </div>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2 block">Kategori Masalah</label>
                            <select class="form-input w-full px-5 py-3 rounded-2xl text-sm appearance-none">
                                <option>Ibadah & Fikih</option>
                                <option>Keluarga & Pernikahan</option>
                                <option>Muamalah (Ekonomi)</option>
                                <option>Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2 block">Pertanyaan Anda</label>
                            <textarea rows="6" class="form-input w-full px-5 py-3 rounded-2xl text-sm" placeholder="Tuliskan pertanyaan secara detail..."></textarea>
                        </div>

                        <button class="bg-emerald-900 text-amber-500 w-full py-4 rounded-2xl text-xs font-bold uppercase tracking-[0.3em] hover:bg-emerald-800 transition-all shadow-lg">
                            Kirim Pertanyaan Sekarang
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-10">
                <div class="bg-amber-50 rounded-[3rem] p-10 border border-amber-200/50">
                    <h3 class="text-amber-900 font-bold text-sm uppercase tracking-widest mb-6">Dijawab Oleh:</h3>
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-emerald-900 rounded-full flex-shrink-0"></div>
                            <div>
                                <h4 class="text-xs font-bold text-emerald-900 uppercase">KH. Ahmad Dahlan</h4>
                                <p class="text-[10px] text-amber-700/60 uppercase font-bold tracking-tighter">Pengasuh Pesantren KIK</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-emerald-700 rounded-full flex-shrink-0"></div>
                            <div>
                                <h4 class="text-xs font-bold text-emerald-900 uppercase">Ust. Muhammad Ali, M.Ag</h4>
                                <p class="text-[10px] text-amber-700/60 uppercase font-bold tracking-tighter">Ketua Dewan Fatwa</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-emerald-900 font-bold text-[10px] uppercase tracking-[0.3em] mb-6 flex items-center gap-3">
                        Jawaban Terbaru <span class="h-px bg-emerald-100 flex-1"></span>
                    </h3>
                    <div class="space-y-4">
                        <div class="p-5 bg-white border border-gray-100 rounded-2xl hover:border-amber-500 transition cursor-pointer shadow-sm">
                            <span class="text-[8px] font-black text-amber-600 uppercase mb-2 block">Fikih Ibadah</span>
                            <h5 class="text-xs font-bold text-emerald-900 leading-snug">Hukum Mengulang Shalat Karena Kurang Khusyuk?</h5>
                        </div>
                        <div class="p-5 bg-white border border-gray-100 rounded-2xl hover:border-amber-500 transition cursor-pointer shadow-sm">
                            <span class="text-[8px] font-black text-amber-600 uppercase mb-2 block">Muamalah</span>
                            <h5 class="text-xs font-bold text-emerald-900 leading-snug">E-Wallet dan Cashback dalam Pandangan Syariah</h5>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="py-12 text-center">
        <p class="text-[10px] font-bold text-slate-300 uppercase tracking-[0.4em]">Kunuuzul Imam Kauman &copy; 2025</p>
    </footer>

</body>
</html>