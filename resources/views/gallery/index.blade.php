<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Galeri - POLRI</title>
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
                <h1 class="font-semibold text-lg leading-none text-white tracking-tighter">POLRI</h1>
                <p class="text-[9px] uppercase tracking-[0.1em] text-polri-gold font-bold">Republik Indonesia</p>
            </div>
        </div>
        
        <ul class="hidden md:flex items-center gap-8 text-[12px] font-medium tracking-wide">
            <li>
                <a href="{{ url('/home') }}" class="text-gray-400 hover:text-white transition uppercase">BERANDA</a>
            </li>
            <li class="border-l border-gray-800 pl-8">
                <form action="{{ route('logout') }}" method="POST" id="logout-form">
                    @csrf
                    <button type="submit" class="text-red-500 hover:text-red-400 font-bold transition uppercase tracking-widest text-[11px]">
                        LOGOUT
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <div class="p-8 md:p-16 max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div>
                <p class="text-polri-gold text-[10px] font-bold tracking-[0.5em] uppercase mb-2">Control Panel</p>
                <h2 class="text-4xl font-black text-white uppercase tracking-tighter italic">Manajemen Galeri</h2>
                <div class="w-12 h-1 bg-polri-gold mt-4"></div>
            </div>
            
            <a href="{{ route('gallery.create') }}" class="bg-white text-black px-8 py-4 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-polri-gold hover:text-white transition-all shadow-lg">
                + Tambah Dokumentasi
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($galleries as $item)
            <div class="group bg-[#0a0a0a] border border-gray-900 rounded-sm overflow-hidden flex flex-col transition-all duration-500 hover:border-gray-700 shadow-2xl">
                
                <div class="relative aspect-video overflow-hidden border-b border-gray-900">
                    <img src="{{ asset('storage/' . $item->image) }}" 
                         class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-110">
                    
                    <div class="absolute top-4 left-4">
                        <span class="bg-black/80 backdrop-blur-md text-polri-gold text-[8px] font-bold px-3 py-1 uppercase tracking-widest border border-polri-gold/30">
                            ID: {{ $item->id }}
                        </span>
                    </div>
                </div>

                <div class="p-6 flex-grow">
                    <h3 class="text-white font-bold uppercase tracking-wider text-sm mb-2 group-hover:text-polri-gold transition-colors">
                        {{ $item->title }}
                    </h3>
                    <p class="text-gray-500 text-[11px] leading-relaxed line-clamp-3 mb-6 italic">
                        {{ $item->description }}
                    </p>
                </div>

                <div class="grid grid-cols-2 border-t border-gray-900">
                    <a href="{{ route('gallery.edit', $item->id) }}" 
                       class="py-4 text-[10px] font-bold text-gray-400 hover:text-white hover:bg-gray-900 text-center uppercase tracking-widest transition-all border-r border-gray-900">
                        Edit Data
                    </a>
                    
                    <form action="{{ route('gallery.destroy', $item->id) }}" method="POST" 
                          onsubmit="return confirm('Sistem: Yakin ingin menghapus dokumentasi ini?')"
                          class="w-full">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full py-4 text-[10px] font-bold text-gray-600 hover:text-red-500 hover:bg-red-500/5 text-center uppercase tracking-widest transition-all">
                            Hapus Permanen
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full py-32 text-center border border-dashed border-gray-800">
                <p class="text-gray-600 text-[10px] uppercase tracking-[0.5em]">Database Kosong / Belum ada data galeri.</p>
            </div>
            @endforelse
        </div>
    </div>

</body>
</html>