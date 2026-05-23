<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Kegiatan - POLRI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .text-polri-gold { color: #B48B34; }
        .bg-polri-gold { background-color: #B48B34; }
        .border-polri-gold { border-color: #B48B34; }
    </style>
</head>
<body class="bg-black text-white">

    <nav class="bg-black/90 backdrop-blur-md border-b border-gray-800 px-10 py-3 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="h-10">
            <div>
                <h1 class="font-semibold text-lg leading-none text-white">POLRI</h1>
                <p class="text-[9px] uppercase tracking-[0.1em] text-polri-gold">Republik Indonesia</p>
            </div>
        </div>
        
        <ul class="hidden md:flex items-center gap-8 text-[12px] font-medium tracking-wide">
            <li>
                <a href="{{ url('/home') }}" class="{{ request()->is('home') ? 'text-polri-gold' : 'text-gray-400 hover:text-white' }} transition uppercase">BERANDA</a>
            </li>
            <li>
                <a href="{{ url('/home#tentang') }}" class="text-gray-400 hover:text-white transition uppercase">TENTANG</a>
            </li>
            <li>
                <a href="{{ url('/home#layanan') }}" class="text-gray-400 hover:text-white transition uppercase">LAYANAN</a>
            </li>
            <li>
                <a href="{{ url('/public-gallery') }}" class="text-polri-gold transition uppercase font-bold">GALERI</a>
            </li>
            <li>
                <a href="{{ url('/home#hubungi') }}" class="text-gray-400 hover:text-white transition uppercase">HUBUNGI</a>
            </li>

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

    <section class="min-h-screen py-24 px-8 md:px-24">
        <div class="container mx-auto">
            <div class="mb-16">
                <p class="text-polri-gold text-[10px] font-bold tracking-[0.5em] uppercase mb-2">Arsip Dokumentasi</p>
                <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tighter">Galeri Kegiatan</h1>
                <div class="w-16 h-1 bg-polri-gold mt-6"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($galleries as $item)
                    <div class="group bg-[#0a0a0a] border border-gray-900 overflow-hidden transition-all duration-500 hover:border-polri-gold">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="{{ asset('storage/' . $item->image) }}" 
                                 alt="{{ $item->title }}"
                                 class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-700">
                        </div>
                        <div class="p-6">
                            <h3 class="text-white font-bold text-sm uppercase tracking-wider mb-2 group-hover:text-polri-gold transition-colors">
                                {{ $item->title }}
                            </h3>
                            <p class="text-gray-500 text-[11px] leading-relaxed line-clamp-2">
                                {{ $item->description }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 italic uppercase tracking-widest text-xs">Belum ada dokumentasi tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

    <footer class="bg-black border-t border-gray-900 py-12 px-12 md:px-24 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="text-[10px] text-gray-600 tracking-[0.2em] uppercase text-center md:text-left">
            &copy; 2026 POLRI. All Rights Reserved.
        </div>
        <div class="flex items-center gap-8 text-[10px] font-bold tracking-[0.4em] text-gray-500 uppercase">
            <span class="text-polri-gold">Presisi</span>
            <span>Polda Metro Jaya</span>
        </div>
    </footer>

</body>
</html>