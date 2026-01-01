<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Khidmat - Kunuuzul Imam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --kik-green: #01412e; --kik-gold: #d4af37; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #ffffff; color: #1a1a1a; }
        
        .bg-kik { background-color: var(--kik-green); }
        .text-kik { color: var(--kik-green); }
        
        /* Efek Kartu Lebih Dalam */
        .contact-card {
            background: #fff;
            border: 1px solid #f0f0f0;
            border-radius: 28px;
            padding: 40px;
            transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1);
            position: relative;
            z-index: 10;
        }
        .contact-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 30px 60px rgba(1, 65, 46, 0.08);
            border-color: var(--kik-gold);
        }

        /* Tombol Hubungi yang Solid */
        .btn-hubungi {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px 28px;
            background: #f1f5f9;
            color: var(--kik-green);
            border-radius: 16px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            overflow: hidden;
            transition: all 0.3s ease;
            z-index: 1;
        }
        .btn-hubungi::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: var(--kik-green);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            z-index: -1;
        }
        .btn-hubungi:hover { color: #fff; transform: scale(1.02); }
        .btn-hubungi:hover::before { left: 0; }

        /* Aksen Background */
        .ornament {
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(1,65,46,0.03) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
            z-index: 0;
        }
    </style>
</head>
<body class="antialiased overflow-x-hidden">

    <header class="relative pt-32 pb-20 px-6 md:px-20 bg-kik overflow-hidden">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-white/5 rounded-full -mr-40 -mt-40 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-amber-500/10 rounded-full -ml-20 -mb-20 blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto relative z-10">
            <span class="text-[10px] font-black text-amber-500 uppercase tracking-[0.6em] mb-4 block">Official Directory</span>
            <h1 class="text-5xl md:text-7xl font-extrabold text-white tracking-tighter uppercase mb-6 leading-none">
                Hubungi <br> <span class="text-amber-500 italic font-light">Layanan Kami.</span>
            </h1>
            <p class="text-white/60 text-sm md:text-base max-w-xl leading-relaxed">
                Pintu komunikasi terbuka lebar untuk wali santri dan calon santri. Silahkan hubungi unit layanan sesuai kebutuhan Anda.
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 md:px-20 py-24 relative">
        <div class="ornament top-0 left-0"></div>
        <div class="ornament bottom-0 right-0"></div>

        <div class="mb-24">
            <div class="flex items-center gap-6 mb-12">
                <h2 class="text-sm font-black uppercase tracking-[0.3em] text-kik">Pengurus & Yayasan</h2>
                <div class="h-[1px] bg-gray-100 flex-grow"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="contact-card group">
                    <div class="flex justify-between items-start mb-8">
                        <div class="label-status text-[10px] font-black uppercase text-green-600 bg-green-50 px-4 py-1.5 rounded-full flex items-center gap-2">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> Respons Cepat
                        </div>
                        <p class="text-[10px] font-bold text-gray-300">ADMIN-01</p>
                    </div>
                    <h4 class="text-xs font-bold text-amber-600 uppercase tracking-widest mb-2">Ketua Yayasan</h4>
                    <h3 class="text-3xl font-black text-kik mb-10 uppercase tracking-tighter">Ust. Badrus Sholeh, M.Pd</h3>
                    
                    <a href="https://wa.me/628..." target="_blank" class="btn-hubungi">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        Hubungi via WhatsApp
                    </a>
                </div>

                <div class="contact-card group">
                    <div class="flex justify-between items-start mb-8">
                        <div class="label-status text-[10px] font-black uppercase text-green-600 bg-green-50 px-4 py-1.5 rounded-full flex items-center gap-2">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> Respons Cepat
                        </div>
                        <p class="text-[10px] font-bold text-gray-300">ADMIN-02</p>
                    </div>
                    <h4 class="text-xs font-bold text-amber-600 uppercase tracking-widest mb-2">Sekretaris</h4>
                    <h3 class="text-3xl font-black text-kik mb-10 uppercase tracking-tighter">Ust. Hamdan Mukti</h3>
                    
                    <a href="https://wa.me/628..." target="_blank" class="btn-hubungi">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        Hubungi via WhatsApp
                    </a>
                </div>
            </div>
        </div>

        <div>
            <div class="flex items-center gap-6 mb-12">
                <h2 class="text-sm font-black uppercase tracking-[0.3em] text-kik">Wilayah & Asrama</h2>
                <div class="h-[1px] bg-gray-100 flex-grow"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="contact-card !p-8 border-t-4 border-t-kik flex flex-col justify-between">
                    <div>
                        <p class="text-[10px] font-black text-amber-500 uppercase tracking-widest mb-6">Asrama: Al-Ghazali</p>
                        <h3 class="text-xl font-extrabold text-kik mb-8 uppercase tracking-tighter">Kang M. Ridho</h3>
                    </div>
                    <a href="#" class="btn-hubungi !py-4 !rounded-xl !text-[9px]">WhatsApp Kami</a>
                </div>
                <div class="contact-card !p-8 border-t-4 border-t-kik flex flex-col justify-between">
                    <div>
                        <p class="text-[10px] font-black text-amber-500 uppercase tracking-widest mb-6">Asrama: Asy-Syafii</p>
                        <h3 class="text-xl font-extrabold text-kik mb-8 uppercase tracking-tighter">Kang Zulkifli</h3>
                    </div>
                    <a href="#" class="btn-hubungi !py-4 !rounded-xl !text-[9px]">WhatsApp Kami</a>
                </div>
                <div class="contact-card !p-8 border-t-4 border-t-kik flex flex-col justify-between">
                    <div>
                        <p class="text-[10px] font-black text-amber-500 uppercase tracking-widest mb-6">Asrama: Khadijah</p>
                        <h3 class="text-xl font-extrabold text-kik mb-8 uppercase tracking-tighter">Ustadzah Laila</h3>
                    </div>
                    <a href="#" class="btn-hubungi !py-4 !rounded-xl !text-[9px]">WhatsApp Kami</a>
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