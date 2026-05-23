<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dokumentasi - Admin Polri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family:z 'Poppins', sans-serif; }
        .text-polri-gold { color: #B48B34; }
        .bg-polri-gold { background-color: #B48B34; }
        .focus-gold:focus { border-color: #B48B34; ring-color: #B48B34; }
    </style>
</head>
<body class="bg-black text-white min-h-screen flex flex-col">

    <nav class="bg-black border-b border-gray-900 px-10 py-4 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="w-2 h-2 bg-polri-gold rounded-full animate-pulse"></div>
            <h1 class="font-bold text-xs uppercase tracking-[0.3em] text-gray-500">Mode Input Data</h1>
        </div>
        <a href="{{ route('gallery.index') }}" class="text-[10px] font-bold text-gray-400 hover:text-white transition uppercase tracking-widest">
            ← Kembali ke Daftar
        </a>
    </nav>

    <div class="flex-grow flex items-center justify-center p-6">
        <div class="w-full max-w-xl bg-[#0a0a0a] border border-gray-900 p-8 md:p-12 shadow-2xl">
            
            <div class="mb-10 text-center">
                <p class="text-polri-gold text-[10px] font-bold tracking-[0.5em] uppercase mb-2">Manajemen Konten</p>
                <h2 class="text-3xl font-black text-white uppercase tracking-tighter">Tambah Foto</h2>
                <div class="w-12 h-1 bg-polri-gold mx-auto mt-4"></div>
            </div>

            <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 ml-1">Judul Kegiatan</label>
                    <input type="text" name="title" required
                           class="w-full bg-black border border-gray-800 px-4 py-3 text-sm text-white focus:outline-none focus:border-polri-gold transition-all"
                           placeholder="Contoh: Pengamanan Arus Mudik 2026">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 ml-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="4" required
                              class="w-full bg-black border border-gray-800 px-4 py-3 text-sm text-white focus:outline-none focus:border-polri-gold transition-all resize-none"
                              placeholder="Jelaskan detail kegiatan secara singkat..."></textarea>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 ml-1">Unggah Dokumentasi</label>
                    <div class="relative group">
                        <input type="file" name="image" required
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="w-full bg-black border border-dashed border-gray-800 px-4 py-8 text-center group-hover:border-polri-gold transition-all">
                            <span class="text-gray-500 text-[10px] uppercase tracking-widest group-hover:text-white">Klik untuk pilih gambar atau tarik file ke sini</span>
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" 
                            class="w-full bg-white text-black font-black text-[11px] uppercase tracking-[0.3em] py-4 hover:bg-polri-gold hover:text-white transition-all duration-300 shadow-lg">
                        Simpan ke Galeri
                    </button>
                </div>

            </form>
        </div>
    </div>

</body>
</html>