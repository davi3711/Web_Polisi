<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - POLRI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .text-polri-gold { color: #B48B34; }
        .bg-polri-gold { background-color: #B48B34; }
        .border-polri-gold { border-color: #B48B34; }
    </style>
</head>
<body class="bg-black text-white min-h-screen">

    <nav class="bg-black/90 backdrop-blur-md border-b border-gray-800 px-10 py-3 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="h-10">
            <div>
                <h1 class="font-semibold text-lg leading-none text-white">POLRI</h1>
                <p class="text-[9px] uppercase tracking-[0.1em] text-polri-gold">Republik Indonesia</p>
            </div>
        </div>
        
        <ul class="hidden md:flex items-center gap-8 text-[12px] font-medium tracking-wide">
            <li><a href="{{ url('/admin') }}" class="text-gray-400 hover:text-white transition uppercase">BERANDA UTAMA</a></li>
            <li class="border-l border-gray-800 pl-8">
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="text-red-500 hover:text-red-400 font-bold transition uppercase tracking-widest text-[11px]">
                    LOGOUT
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </li>
        </ul>
    </nav>

    <div class="max-w-4xl mx-auto px-6 py-24">
        <div class="mb-16 text-center md:text-left">
            <p class="text-polri-gold text-[10px] font-bold tracking-[0.5em] uppercase mb-2">Internal System</p>
            <h1 class="text-5xl font-black text-white uppercase tracking-tighter italic">Dashboard Admin</h1>
            <div class="w-16 h-1 bg-polri-gold mt-4 mx-auto md:mx-0"></div>
            <p class="text-gray-500 mt-8 text-sm uppercase tracking-widest leading-relaxed">
                Selamat datang, Komandan. Panel ini khusus untuk manajemen konten galeri publik.
            </p>
        </div>

        <div class="max-w-2xl">
            <a href="{{ route('gallery.index') }}" class="group block relative p-12 bg-[#0a0a0a] border border-gray-900 rounded-sm hover:border-polri-gold transition-all duration-500 shadow-2xl">
                <div class="flex justify-between items-start mb-10">
                    <div class="p-4 bg-polri-gold/10 border border-polri-gold/20 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-polri-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="flex flex-col items-end">
                        <span class="text-[10px] font-bold text-gray-700 uppercase tracking-widest group-hover:text-polri-gold transition-colors">Akses Penuh</span>
                        <div class="h-px w-8 bg-gray-800 mt-2 group-hover:bg-polri-gold transition-all"></div>
                    </div>
                </div>

                <h3 class="text-2xl font-bold text-white uppercase tracking-wider mb-4 group-hover:text-polri-gold transition-colors">Kelola Galeri Publik</h3>
                <p class="text-xs text-gray-500 leading-relaxed uppercase tracking-[0.1em]">
                    Masuk ke menu utama untuk menambah dokumentasi baru, mengubah deskripsi, atau menghapus foto kegiatan yang sudah tidak relevan.
                </p>
                
                <div class="mt-10 flex items-center gap-3 text-polri-gold text-[11px] font-bold tracking-[0.2em] uppercase transition-all duration-500 group-hover:gap-5">
                    BUKA PANEL GALERI <span>→</span>
                </div>

                <div class="absolute top-0 right-0 w-2 h-2 border-t border-r border-gray-800 group-hover:border-polri-gold transition-colors"></div>
                <div class="absolute bottom-0 left-0 w-2 h-2 border-b border-l border-gray-800 group-hover:border-polri-gold transition-colors"></div>
            </a>
        </div>

        <div class="mt-24 pt-8 border-t border-gray-900 flex flex-col md:flex-row justify-between items-center gap-6 text-[10px] text-gray-600 uppercase tracking-[0.2em]">
            <p>&copy; 2026 POLRI Internal System</p>
            <p class="text-polri-gold font-bold italic tracking-normal">Rastra Sewakottama — Abdi Utama bagi Nusa Bangsa</p>
        </div>
    </div>

</body>
</html>