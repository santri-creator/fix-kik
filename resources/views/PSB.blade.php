<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSB Kunuuzul Imam - Official Journey</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;400;700;800&family=Amiri:ital,wght@1,700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #011f18; color: #fff; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        
        .stitch-line {
            position: fixed; left: 40px; top: 0; bottom: 0; width: 2px;
            background: repeating-linear-gradient(to bottom, #d4af37 0, #d4af37 15px, transparent 15px, transparent 30px);
            opacity: 0.2; z-index: 0;
        }

        .bg-text-parallax {
            font-family: 'Amiri', serif; font-size: 35vw; color: rgba(212, 175, 55, 0.02);
            position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
            z-index: -1; white-space: nowrap; pointer-events: none;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(212, 175, 55, 0.1);
            border-radius: 40px;
            transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .glass-panel:hover {
            background: rgba(212, 175, 55, 0.05);
            border-color: #d4af37;
            transform: scale(1.02);
        }

        .btn-signature {
            background: #d4af37;
            color: #011f18;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.3);
            transition: all 0.4s ease;
            cursor: pointer;
        }
        .btn-signature:hover {
            box-shadow: 0 0 50px rgba(212, 175, 55, 0.6);
            transform: translateY(-5px);
            background: #fff;
        }
    </style>
</head>
<body class="antialiased">

    <div class="stitch-line"></div>
    <div class="bg-text-parallax">كنوز الإمام</div>

    <header class="min-h-screen flex flex-col justify-center px-10 md:px-32 lg:px-48 relative">
        <div class="max-w-6xl">
            <div class="flex items-center gap-4 mb-8">
                <span class="w-12 h-[2px] bg-amber-500"></span>
                <span class="text-amber-500 font-bold tracking-[0.6em] uppercase text-[10px]">Tahun Ajaran 2025/2026</span>
            </div>
            <h1 class="text-6xl md:text-8xl lg:text-[10rem] font-black leading-none tracking-tighter mb-12">
                MULAI <br> <span class="text-transparent" style="-webkit-text-stroke: 1.5px #d4af37;">KHIDMAT.</span>
            </h1>
            <div class="flex flex-wrap items-center gap-10">
                <a href="/daftar" class="btn-signature px-12 py-6 rounded-2xl text-xs">
                    Daftar Sekarang
                </a>
                <p class="text-[10px] font-bold text-white/30 uppercase tracking-[0.4em] max-w-xs">
                    Portal Resmi Penerimaan Santri Baru Kunuuzul Imam Kauman
                </p>
            </div>
        </div>
    </header>

    <main class="px-10 md:px-32 lg:px-48 pb-60 space-y-48">

        <section class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <div class="glass-panel p-12 md:p-16">
                <h2 class="text-amber-500 text-xs font-black uppercase tracking-[0.5em] mb-10 italic">01. Persyaratan Berkas</h2>
                <div class="space-y-8">
                    <div class="flex justify-between items-center border-b border-white/5 pb-6">
                        <span class="text-sm font-bold uppercase tracking-widest text-white/70">Ijazah & SKL</span>
                        <span class="text-amber-500 font-black italic">3 Rangkap</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-white/5 pb-6">
                        <span class="text-sm font-bold uppercase tracking-widest text-white/70">KK & Akta Kelahiran</span>
                        <span class="text-amber-500 font-black italic">Berkas Asli</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-white/5 pb-6">
                        <span class="text-sm font-bold uppercase tracking-widest text-white/70">Pas Foto Digital</span>
                        <span class="text-amber-500 font-black italic">Background Merah</span>
                    </div>
                    <div class="flex justify-between items-center pb-2">
                        <span class="text-sm font-bold uppercase tracking-widest text-white/70">Surat Sehat</span>
                        <span class="text-amber-500 font-black italic">Dokter Resmi</span>
                    </div>
                </div>
            </div>
            <div class="space-y-6">
                <h3 class="text-4xl font-bold italic font-serif">Amanah & Ketelitian.</h3>
                <p class="text-sm text-white/40 leading-relaxed uppercase font-medium tracking-wide">
                    Kami sangat menghargai ketertiban administrasi. Pastikan seluruh berkas telah disiapkan secara digital untuk mempermudah proses verifikasi pendaftaran di meja panitia.
                </p>
            </div>
        </section>

        <section class="space-y-16">
            <div class="flex flex-col md:flex-row justify-between items-end gap-6">
                <div>
                    <h3 class="text-amber-500 font-bold uppercase text-[10px] tracking-[0.5em] mb-4 italic">Timeline</h3>
                    <h2 class="text-5xl font-black italic tracking-tighter uppercase">Agenda Penting</h2>
                </div>
                <a href="brosur-kik-2025.pdf" download class="group flex items-center gap-4 bg-white/5 border border-white/10 px-8 py-4 rounded-2xl hover:border-amber-500 transition-all duration-500">
                    <div class="text-right">
                        <p class="text-[9px] font-bold text-white/30 uppercase tracking-widest group-hover:text-amber-500">Unduh Berkas</p>
                        <p class="text-[11px] font-black uppercase">Brosur Lengkap 2025</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-500 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="glass-panel p-8 border-t-4 border-t-amber-500">
                    <p class="text-amber-500 font-bold text-[10px] mb-4 italic">Gelombang I</p>
                    <h4 class="text-xs font-black uppercase tracking-widest mb-2">Pendaftaran</h4>
                    <p class="text-[11px] text-white/50">01 Jan - 28 Feb 2025</p>
                </div>
                <div class="glass-panel p-8 opacity-60">
                    <p class="text-white/30 font-bold text-[10px] mb-4 italic">Tahap Seleksi</p>
                    <h4 class="text-xs font-black uppercase tracking-widest mb-2">Ujian Lisan</h4>
                    <p class="text-[11px] text-white/50">02 Maret 2025</p>
                </div>
                <div class="glass-panel p-8 opacity-60">
                    <p class="text-white/30 font-bold text-[10px] mb-4 italic">Hasil</p>
                    <h4 class="text-xs font-black uppercase tracking-widest mb-2">Pengumuman</h4>
                    <p class="text-[11px] text-white/50">05 Maret 2025</p>
                </div>
                <div class="glass-panel p-8 opacity-60">
                    <p class="text-white/30 font-bold text-[10px] mb-4 italic">Final</p>
                    <h4 class="text-xs font-black uppercase tracking-widest mb-2">Daftar Ulang</h4>
                    <p class="text-[11px] text-white/50">06 - 15 Maret 2025</p>
                </div>
            </div>
        </section>

        <section class="glass-panel p-8 md:p-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h3 class="text-amber-500 font-bold uppercase text-[10px] tracking-[0.5em] mb-6 italic">Lokasi Strategis</h3>
                    <h2 class="text-4xl font-black italic mb-6">Kunjungi <br>Ndalem Kami.</h2>
                    <p class="text-xs text-white/40 leading-relaxed mb-8 uppercase tracking-widest">
                        Gedung Kunuuzul Imam, Kauman, Kendal. <br>
                        Pusat pendidikan Al-Qur'an dan Kitab Kuning.
                    </p>
                    <a href="https://maps.app.goo.gl/..." target="_blank" class="inline-block border border-amber-500/30 px-8 py-4 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-amber-500 hover:text-[#011f18] transition-all">
                        Petunjuk Arah Google Maps
                    </a>
                </div>
                <div class="rounded-3xl overflow-hidden grayscale contrast-125 opacity-50 hover:grayscale-0 hover:opacity-100 transition-all duration-1000 h-80 shadow-2xl border border-white/5">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.6!2d110.2!3d-6.9!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwNTQnMDAuMCJTIDExMMKwMTInMDAuMCJF!5e0!3m2!1sid!2sid!4v123456789" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </section>

        <section class="relative pt-20">
            <h2 class="text-[12vw] font-black text-white/[0.03] absolute -top-20 left-0 right-0 text-center tracking-[0.3em] pointer-events-none uppercase">Workflow</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative z-10">
                <div class="glass-panel p-10 text-center">
                    <span class="text-amber-500 font-bold italic mb-6 block">01 / Registrasi</span>
                    <p class="text-[10px] text-white/40 uppercase font-black leading-loose">Pengisian formulir lengkap melalui portal pendaftaran digital KIK.</p>
                </div>
                <div class="glass-panel p-10 text-center border-amber-500/30">
                    <span class="text-amber-500 font-bold italic mb-6 block">02 / Validasi</span>
                    <p class="text-[10px] text-white/40 uppercase font-black leading-loose">Pelaksanaan ujian seleksi akademik dan wawancara lisan.</p>
                </div>
                <div class="glass-panel p-10 text-center">
                    <span class="text-amber-500 font-bold italic mb-6 block">03 / Ijab Qobul</span>
                    <p class="text-[10px] text-white/40 uppercase font-black leading-loose">Penyerahan santri secara adat kepada Pengasuh di Ndalem Masyayikh.</p>
                </div>
            </div>
        </section>

    </main>

    <footer class="py-40 text-center border-t border-white/5 relative">
        <h2 class="text-6xl md:text-9xl font-black italic tracking-tighter opacity-10 mb-20 uppercase">Join Us.</h2>
        <div class="relative z-10">
            <a href="/daftar" class="btn-signature px-20 py-8 rounded-full text-sm inline-block shadow-2xl">
                Buka Formulir Online
            </a>
            <div class="mt-40 space-y-6">
                <p class="font-arabic text-4xl text-white/20 italic">بالتوفيق والنجاح</p>
                <p class="text-[10px] font-black text-white/10 uppercase tracking-[1em]">Kunuuzul Imam Kauman Kendal</p>
            </div>
        </div>
    </footer>

</body>
</html>