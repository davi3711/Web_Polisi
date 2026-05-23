<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'POLRI') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Warna Kuning Polisi Kustom */
        .text-polri-gold { color: #B48B34; }
        .bg-polri-gold { background-color: #B48B34; }
        .border-polri-gold { border-color: #B48B34; }
    </style>
</head>
<body class="bg-black text-white"> <nav class="bg-black border-b border-gray-800 px-8 py-4 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-4">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="h-12 border-r border-polri-gold pr-4">
            <div>
                <h1 class="font-bold text-xl text-white leading-tight">POLRI</h1>
                <p class="text-[10px] uppercase font-semibold text-polri-gold">Kepolisian Negara Republik Indonesia</p>
            </div>
        </div>
        
        <ul class="hidden md:flex items-center gap-6 text-sm font-bold">
            <li class="hover:text-polri-gold cursor-pointer uppercase">Tentang</li>
            <li class="hover:text-polri-gold cursor-pointer uppercase text-polri-gold underline decoration-2 underline-offset-8">Informasi</li>
            <li class="hover:text-polri-gold cursor-pointer uppercase">Layanan</li>
            <li class="hover:text-polri-gold cursor-pointer uppercase">Hubungi</li>
        </ul>
    </nav>

    @yield('content')

    <footer class="fixed bottom-0 w-full bg-black border-t border-gray-800 p-2 text-[10px] flex justify-between px-8 text-gray-400">
        <div>&copy; 2026 KEPOLISIAN NEGARA REPUBLIK INDONESIA</div>
        <div class="text-polri-gold uppercase font-bold tracking-widest">Rastra Sewakottama</div>
    </footer>

</body>
</html>