<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir & Rincian PSB | KIK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;400;700;800&family=Amiri:ital,wght@1,700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #011f18; color: #fff; font-family: 'Plus Jakarta Sans', sans-serif; }
        .stitch-line {
            position: fixed; left: 40px; top: 0; bottom: 0; width: 2px;
            background: repeating-linear-gradient(to bottom, #d4af37 0, #d4af37 15px, transparent 15px, transparent 30px);
            opacity: 0.1; z-index: 0;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(212, 175, 55, 0.1);
            border-radius: 30px;
        }
        input, select, textarea {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(212, 175, 55, 0.2) !important;
            color: white !important;
            transition: all 0.3s ease;
        }
        input:focus { border-color: #d4af37 !important; outline: none; background: rgba(255, 255, 255, 0.1) !important; }
        .btn-submit { background: #d4af37; color: #011f18; font-weight: 800; transition: all 0.4s ease; cursor: pointer; }
        .btn-submit:hover { background: #fff; transform: scale(1.02); box-shadow: 0 0 30px rgba(212, 175, 55, 0.4); }
        .table-premium th { text-transform: uppercase; font-size: 10px; letter-spacing: 0.2em; color: #d4af37; border-bottom: 1px solid rgba(212, 175, 55, 0.2); padding: 20px; }
        .table-premium td { padding: 20px; font-size: 13px; border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
        
        /* Animasi Muncul */
        .fade-in { animation: fadeIn 0.8s ease forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="antialiased pb-20">

    <div class="stitch-line"></div>

    <main class="max-w-5xl mx-auto px-6 pt-20">
        
        <header class="mb-20">
            <a href="/" class="text-amber-500 text-[10px] font-bold uppercase tracking-widest mb-4 inline-block">← Kembali ke Informasi</a>
            <h1 class="text-5xl font-black italic tracking-tighter">FORMULIR <br> <span class="text-transparent" style="-webkit-text-stroke: 1px #d4af37;">PENDAFTARAN.</span></h1>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <div class="lg:col-span-8">
                <div id="formArea">
                    <form id="psbForm" class="glass-panel p-8 md:p-12 space-y-8">
                        <h3 class="text-amber-500 font-bold uppercase text-[10px] tracking-widest mb-6">Data Calon Santri</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[9px] uppercase font-bold text-white/40">Nama Lengkap *</label>
                                <input type="text" id="nama" required class="w-full px-5 py-4 rounded-xl text-sm" placeholder="Contoh: Ahmad Fauzi">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[9px] uppercase font-bold text-white/40">NISN *</label>
                                <input type="number" id="nisn" required class="w-full px-5 py-4 rounded-xl text-sm" placeholder="10 Digit NISN">
                            </div>
                        </div>

                        <div class="pt-8 border-t border-white/5">
                            <h3 class="text-amber-500 font-bold uppercase text-[10px] tracking-widest mb-6">Data Wali Santri</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-[9px] uppercase font-bold text-white/40">Nama Ayah/Wali *</label>
                                    <input type="text" id="wali" required class="w-full px-5 py-4 rounded-xl text-sm">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[9px] uppercase font-bold text-white/40">Nomor WhatsApp Wali *</label>
                                    <input type="tel" id="whatsapp" required class="w-full px-5 py-4 rounded-xl text-sm" placeholder="08xxxx">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit w-full py-5 rounded-2xl uppercase text-[11px] tracking-[0.3em] mt-10">
                            Kirim Data Pendaftaran
                        </button>
                    </form>
                </div>

                <div id="successArea" class="hidden glass-panel p-12 md:p-20 text-center fade-in">
                    <div class="w-20 h-20 bg-amber-500 rounded-full flex items-center justify-center mx-auto mb-8 shadow-[0_0_40px_rgba(212,175,55,0.4)]">
                        <svg class="w-10 h-10 text-[#011f18]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h2 class="text-3xl font-black italic mb-4">Pendaftaran Terkirim!</h2>
                    <p class="text-white/40 text-[10px] uppercase tracking-[0.2em] leading-relaxed mb-10">
                        Data telah tersimpan. Sistem akan membuka WhatsApp <br> untuk konfirmasi akhir dengan panitia.
                    </p>
                    <a href="/" class="text-amber-500 border-b border-amber-500 pb-1 text-[10px] font-black uppercase tracking-widest">Kembali ke Beranda</a>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-8">
                <div class="glass-panel p-8">
                    <h3 class="text-amber-500 font-bold uppercase text-[10px] tracking-widest mb-6 italic">Rincian Estimasi</h3>
                    <table class="w-full table-premium">
                        <thead>
                            <tr>
                                <th class="text-left">Komponen</th>
                                <th class="text-right">Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-white/60">Pendaftaran</td>
                                <td class="text-right font-bold text-amber-500">Rp 200rb</td>
                            </tr>
                            <tr>
                                <td class="text-white/60">Seragam (5 Stell)</td>
                                <td class="text-right font-bold text-amber-500">Rp 1.2jt</td>
                            </tr>
                            <tr>
                                <td class="text-white/60">Kitab & Modul</td>
                                <td class="text-right font-bold text-amber-500">Rp 450rb</td>
                            </tr>
                            <tr class="bg-white/5">
                                <td class="font-bold">TOTAL AKHIR</td>
                                <td class="text-right font-black text-amber-500">Rp 1.85jt</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="glass-panel p-8 border-l-4 border-amber-500">
                    <h4 class="text-xs font-black uppercase mb-4 tracking-widest text-amber-500 italic">Langkah Konfirmasi</h4>
                    <p class="text-[11px] text-white/50 leading-loose uppercase">
                        Harap konfirmasi pembayaran pendaftaran <span class="text-white font-bold">Rp 200.000,-</span> ke rekening resmi untuk aktivasi jadwal seleksi.
                    </p>
                </div>
            </div>
        </div>

        <footer class="mt-40 text-center">
            <div class="font-arabic text-4xl text-white/10 italic mb-4 italic">بالتوفيق والنجاح</div>
            <p class="text-[9px] font-bold text-white/5 uppercase tracking-[1em]">Kunuuzul Imam Kauman Kendal</p>
        </footer>
    </main>

    <script>
        document.getElementById('psbForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // 1. Ambil Nilai Input
            const nama = document.getElementById('nama').value;
            const nisn = document.getElementById('nisn').value;
            const wali = document.getElementById('wali').value;
            const whatsapp = document.getElementById('whatsapp').value;

            // 2. Ganti Tampilan ke Sukses
            document.getElementById('formArea').classList.add('hidden');
            document.getElementById('successArea').classList.remove('hidden');

            // 3. Susun Pesan WhatsApp
            const nomorPanitia = "6285257769504"; // <-- GANTI DENGAN NOMOR WA PANITIA KIK
            const teksPesan = `Assalamu'alaikum Panitia PSB KIK,%0A%0A` +
                              `Saya telah mengisi formulir online:%0A` +
                              `- *Nama Santri:* ${nama}%0A` +
                              `- *NISN:* ${nisn}%0A` +
                              `- *Wali:* ${wali}%0A` +
                              `- *No. WA:* ${whatsapp}%0A%0A` +
                              `Mohon diproses untuk tahap selanjutnya. Terima kasih.`;

            // 4. Buka WhatsApp setelah delay 1.5 detik
            setTimeout(() => {
                window.open(`https://wa.me/${nomorPanitia}?text=${teksPesan}`, '_blank');
            }, 1500);
        });
    </script>

</body>
</html>