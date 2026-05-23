<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POLRI - Beranda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        html {
        scroll-behavior: smooth; /* Ini kuncinya buat efek nge-scroll halus */
    }
    body { font-family: 'Poppins', sans-serif; }
    .text-polri-gold { color: #B48B34; }
    /* ... style lainnya ... */

        body { font-family: 'Poppins', sans-serif; }
        .text-polri-gold { color: #B48B34; }
        .bg-polri-gold { background-color: #B48B34; }
        /* Overlay halus agar background tidak mengganggu teks */
        .bg-overlay {
            background: linear-gradient(to right, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.3) 100%);
        }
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
            <a href="#home" class="text-gray-400 hover:text-white transition">BERANDA</a>
        </li>
        <li>
            <a href="#tentang" class="text-gray-400 hover:text-white transition">TENTANG</a>
        </li>
        <li>
            <a href="#layanan" class="text-gray-400 hover:text-white transition">LAYANAN</a>
        </li>
        <li>
            <a href="#galeri" class="text-gray-400 hover:text-white transition">GALERI</a>
        </li>
        <li>
            <a href="#hubungi" class="text-gray-400 hover:text-white transition uppercase">HUBUNGI</a>
        </li>

        <li class="border-l border-gray-800 pl-8">
            <a href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="text-red-500 hover:text-red-400 font-bold transition uppercase tracking-widest">
                LOGOUT
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </li>
    </ul>
</nav>

    <section id="home" class="relative h-[100vh] bg-cover bg-center" style="background-image: url('{{ asset('images/bg-utama.jpg') }}');">
        
        <div class="absolute inset-0 bg-overlay"></div>

        <div class="container mx-auto h-full px-12 relative z-10 flex flex-col justify-center">
            <div class="max-w-2xl">
                <p class="text-polri-gold text-xs font-semibold tracking-[0.3em] uppercase mb-3">
                    Kepolisian Negara Republik Indonesia
                </p>

                <h2 class="text-4xl md:text-5xl font-bold leading-tight text-white mb-6">
                    Melindungi, Mengayomi <br> 
                    <span class="font-light italic text-gray-300">& Melayani Masyarakat</span>
                </h2>

                <div class="w-12 h-[2px] bg-polri-gold"></div>
              
            </div>
        </div>
    </section>

   


<section id="tentang" class="bg-[#050505] py-20 px-8 md:px-24 border-t border-gray-900">
    <div class="container mx-auto">
        <div class="flex flex-col md:flex-row gap-16 items-start">
            
            <div class="md:w-1/3 sticky top-32">
                <p class="text-polri-gold text-[10px] font-bold tracking-[0.4em] uppercase mb-4">Lini Masa</p>
                <h3 class="text-4xl font-bold text-white mb-6 uppercase tracking-tighter">Sejarah <br> Singkat Polri</h3>
                <div class="text-6xl font-black text-white/5 select-none">1946</div>
            </div>

            <div class="md:w-2/3 space-y-12">
                
                <div class="group border-l-2 border-gray-800 pl-8 pb-4 hover:border-polri-gold transition-colors duration-500">
                    <span class="text-polri-gold font-bold text-sm tracking-widest">01 JULI 1946</span>
                    <h4 class="text-lg font-semibold text-white mt-2 mb-4 group-hover:text-polri-gold transition-colors">Penetapan Hari Bhayangkara</h4>
                    <p class="text-gray-500 text-sm leading-relaxed max-w-xl">
                        Terbitnya Penetapan Pemerintah Nomor 11 Tahun 1946 yang menempatkan Kepolisian Negara langsung di bawah Perdana Menteri, memperkuat kedudukan Polri dalam struktur negara.
                    </p>
                </div>

                <div class="group border-l-2 border-gray-800 pl-8 pb-4 hover:border-polri-gold transition-colors duration-500">
                    <span class="text-polri-gold font-bold text-sm tracking-widest">MASA REVOLUSI</span>
                    <h4 class="text-lg font-semibold text-white mt-2 mb-4 group-hover:text-polri-gold transition-colors">Perjuangan Kemerdekaan</h4>
                    <p class="text-gray-500 text-sm leading-relaxed max-w-xl">
                        Bersama rakyat dan elemen militer lainnya, Polri aktif dalam front pertempuran fisik melawan penjajah untuk mempertahankan kemerdekaan Republik Indonesia di berbagai daerah.
                    </p>
                </div>

                <div class="group border-l-2 border-gray-800 pl-8 pb-4 hover:border-polri-gold transition-colors duration-500">
                    <span class="text-polri-gold font-bold text-sm tracking-widest">ERA MODERN</span>
                    <h4 class="text-lg font-semibold text-white mt-2 mb-4 group-hover:text-polri-gold transition-colors">Transformasi Menuju Presisi</h4>
                    <p class="text-gray-500 text-sm leading-relaxed max-w-xl">
                        Kini, Polri bertransformasi dengan semangat Presisi (Prediktif, Responsibilitas, Transparansi Berkeadilan) guna menjawab tantangan keamanan di era digital dan globalisasi.
                    </p>
                </div>

                <a href="https://id.wikipedia.org/wiki/Kepolisian_Negara_Republik_Indonesia" class="inline-flex items-center gap-4 text-[10px] font-bold text-polri-gold tracking-[0.2em] group">
                    BACA SEJARAH LENGKAP 
                    <span class="group-hover:translate-x-2 transition-transform">→</span>
                </a>
            </div>

        </div>
    </div>
</section>




<section id="layanan" class="bg-black py-24 px-8 md:px-24">
    <div class="container mx-auto">
        
        <div class="text-center mb-16">
            <p class="text-polri-gold text-[10px] font-bold tracking-[0.5em] uppercase mb-4">Akses Publik</p>
            <h3 class="text-3xl md:text-4xl font-bold text-white uppercase tracking-tight">Layanan Kepolisian</h3>
            <div class="w-12 h-[2px] bg-polri-gold mx-auto mt-6"></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
            
            <a href="#" class="group border border-gray-900 bg-[#080808] p-8 text-center hover:border-polri-gold transition-all duration-300">
                <div class="mb-6 inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-500 group-hover:text-polri-gold transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                    </svg>
                </div>
                <h5 class="text-xs font-bold text-gray-400 group-hover:text-white tracking-widest uppercase transition-colors">SIM Online</h5>
            </a>

            <a href="#" class="group border border-gray-900 bg-[#080808] p-8 text-center hover:border-polri-gold transition-all duration-300">
                <div class="mb-6 inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-500 group-hover:text-polri-gold transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h5 class="text-xs font-bold text-gray-400 group-hover:text-white tracking-widest uppercase transition-colors">E-SKCK</h5>
            </a>

            <a href="#" class="group border border-gray-900 bg-[#080808] p-8 text-center hover:border-polri-gold transition-all duration-300">
                <div class="mb-6 inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-500 group-hover:text-polri-gold transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                </div>
                <h5 class="text-xs font-bold text-gray-400 group-hover:text-white tracking-widest uppercase transition-colors">Pengaduan</h5>
            </a>

            <a href="#" class="group border border-gray-900 bg-[#080808] p-8 text-center hover:border-polri-gold transition-all duration-300">
                <div class="mb-6 inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-500 group-hover:text-polri-gold transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
                <h5 class="text-xs font-bold text-gray-400 group-hover:text-white tracking-widest uppercase transition-colors">SP2HP Online</h5>
            </a>

        </div>

        <div class="mt-12 text-center">
            <p class="text-gray-600 text-[10px] tracking-widest uppercase">
                Butuh bantuan darurat? Hubungi <span class="text-polri-gold font-bold ml-1">110</span>
            </p>
        </div>
    </div>
</section>





<section id="galeri" class="bg-[#050505] py-24 px-8 md:px-24 border-t border-gray-900">
    <div class="container mx-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div class="max-w-xl">
                <p class="text-polri-gold text-[10px] font-bold tracking-[0.4em] uppercase mb-4">Dokumentasi</p>
                <h3 class="text-3xl md:text-4xl font-bold text-white uppercase tracking-tight">Galeri Kegiatan</h3>
            </div>
         <a href="/public-gallery" class="text-[10px] font-bold text-gray-500 hover:text-polri-gold tracking-[0.2em] transition-all duration-300 uppercase border-b border-gray-800 hover:border-polri-gold pb-1">
    Lihat Semua Album
</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 grid-rows-2 gap-4 h-[800px] md:h-[600px]">
            
            <div class="md:col-span-2 md:row-span-2 relative group overflow-hidden border border-gray-900">
                <img src="{{ asset('images/pelantikan.jpg') }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700 ease-in-out" alt="Kegiatan 1">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-end p-8">
                    <p class="text-polri-gold text-[9px] font-bold tracking-widest uppercase mb-2">Operasi Perwira Polri SIP 2026</p>
                    <h4 class="text-white text-lg font-bold uppercase">Pelantikan Perwira</h4>
                </div>
            </div>

            <div class="md:col-span-2 relative group overflow-hidden border border-gray-900">
                <img src="{{ asset('images/demo1.jpg') }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700 ease-in-out" alt="Kegiatan 2">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-end p-6">
                    <h4 class="text-white text-sm font-bold uppercase tracking-wider">Pengamanan Demo Mako Brimob</h4>
                </div>
            </div>

            <div class="relative group overflow-hidden border border-gray-900">
                <img src="{{ asset('images/mudik.jpg') }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700 ease-in-out" alt="Kegiatan 3">
                <div class="absolute inset- group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                    <div class="w-10 h-10 flex items-center justify-center ">
                        <span class="text-white text-xs"></span>
                    </div>
                </div>
            </div>

            <div class="relative group overflow-hidden border border-gray-900">
                <img src="{{ asset('images/demo2.jpg') }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700 ease-in-out" alt="Kegiatan 4">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                    <div class="w-10 h-10 flex items-center justify-center">
                        <span class="text-white text-xs"></span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>











<section id="hubungi" class="bg-black border-t border-gray-900 pt-24 pb-16 px-12 md:px-24">
    <div class="container mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
            
            <div class="col-span-1 md:col-span-1">
                <div class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="h-8">
                    <h2 class="text-white font-bold tracking-tighter text-lg uppercase">Polri</h2>
                </div>
                <p class="text-gray-500 text-[11px] leading-relaxed tracking-wide uppercase">
                    Melayani, Melindungi, dan Mengayomi Masyarakat dengan Integritas.
                </p>
            </div>

            <div>
                <h4 class="text-polri-gold text-[10px] font-bold tracking-[0.3em] uppercase mb-6">Darurat</h4>
                <div class="space-y-4">
                    <div class="group">
                        <p class="text-gray-600 text-[9px] uppercase tracking-widest mb-1">Call Center</p>
                        <p class="text-white text-xl font-black group-hover:text-polri-gold transition-colors">110</p>
                    </div>
                </div>
            </div>

            <div>
                <h4 class="text-polri-gold text-[10px] font-bold tracking-[0.3em] uppercase mb-6">Lokasi & WhatsApp</h4>
                <div class="space-y-6 text-gray-400 text-[11px] leading-relaxed uppercase tracking-wider">
                    <p>Jl. Trunojoyo No. 3, Kebayoran Baru,<br>Jakarta Selatan, DKI Jakarta. 12110.</p>
                    <div class="group cursor-pointer">
                        <p class="text-gray-600 text-[9px] mb-1">WhatsApp Center</p>
                        <p class="text-white hover:text-polri-gold transition-colors">(021) 7218000</p>
                    </div>
                </div>
            </div>

            <div>
                <h4 class="text-polri-gold text-[10px] font-bold tracking-[0.3em] uppercase mb-6">Media Sosial</h4>
                <div class="flex flex-col gap-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                    <a href="https://www.instagram.com/polisirepublikindonesia/" class="hover:text-white transition-colors">Instagram</a>
                    <a href="http://x.com/DivHumas_Polri" class="hover:text-white transition-colors">Twitter (X)</a>
                    <a href="https://www.facebook.com/mabes.polri.co.id/" class="hover:text-white transition-colors">Facebook</a>
                    <a href="https://www.youtube.com/channel/UCPiCGqy-07vQJUySV5Gs-kA" class="hover:text-white transition-colors">YouTube</a>
                </div>
            </div>

        </div>
    </div>
</section>

<footer class="bg-black border-t border-gray-900 py-8 px-12 md:px-24 flex flex-col md:flex-row justify-between items-center gap-6">
    <div class="text-[10px] text-gray-600 tracking-[0.2em] uppercase">
        &copy; 2026 POLRI. All Rights Reserved.
    </div>
    <div class="flex items-center gap-8 text-[10px] font-bold tracking-[0.4em] text-gray-500 uppercase">
        <span class="text-polri-gold">Presisi</span>
        <span class="hover:text-white transition-colors cursor-default">MABES POLRI</span>
        <span class="text-[8px] border border-gray-800 px-2 py-1">v.1.0</span>
    </div>
</footer>
</body>
</html>