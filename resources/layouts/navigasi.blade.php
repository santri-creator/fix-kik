<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PP. Kunuuzul Imam - @yield('title')</title>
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
        .glass-nav { background-color: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); }
        .dark .glass-nav { background-color: rgba(6, 78, 59, 0.8); }
        @keyframes smoothFadeUp { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .fade-reveal { opacity: 0; animation: smoothFadeUp 0.8s forwards; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-emerald-950 dark:text-slate-100 transition-colors duration-300">

    <nav class="glass-nav sticky top-0 z-[100] border-b border-gray-200 dark:border-emerald-800 bg-white/80 backdrop-blur-md dark:bg-emerald-950/80">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-emerald-900 rounded-full flex items-center justify-center border-2 border-amber-500 shadow-lg text-white font-bold text-[10px]">PP.KIK</div>
                <h1 class="hidden sm:block font-bold text-emerald-900 dark:text-white leading-none uppercase tracking-tighter text-sm">Pesantren<br>Kunuuzul Imam Kauman</h1>
            </div>

            <ul class="hidden lg:flex items-center space-x-1 text-[10px] font-bold tracking-[0.15em]">
                <li><a href="{{ url('/') }}" class="px-4 py-2 hover:text-amber-500 transition">HOME</a></li>
                <li class="group relative px-4 py-2">
                    <a href="#">PROFIL ▼</a>
                    <div class="absolute top-full left-0 hidden group-hover:block bg-white dark:bg-emerald-900 shadow-xl rounded-xl p-2 min-w-[180px]">
                        <a href="{{ url('/profil') }}" class="block px-4 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-800 rounded-lg">Sejarah Pondok</a>
                    </div>
                </li>
                <li><a href="{{ url('/berita') }}" class="px-4 py-2 hover:text-amber-500 transition">BERITA</a></li>
                <li><a href="{{ url('/kontak') }}" class="px-4 py-2 hover:text-amber-500 transition">KONTAK</a></li>
            </ul>

            <div class="flex items-center space-x-3">
                <a href="{{ url('/login') }}" class="bg-amber-600 text-white px-5 py-2 rounded-lg text-[10px] font-bold hover:bg-amber-700 shadow-md transition uppercase">Log in</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-emerald-950 dark:bg-black text-emerald-100 py-12 border-t border-emerald-800">
        <div class="container mx-auto px-6 text-center">
            <p class="text-[9px] tracking-[0.1em] opacity-40 uppercase font-bold">© 2025 PP. KUNUUZUL IMAM KAUMAN</p>
        </div>
    </footer>

    <script>
        // Masukkan script tema dark mode dan observer kamu di sini
    </script>
</body>
</html>