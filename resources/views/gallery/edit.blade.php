<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dokumentasi - Admin Polri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .text-polri-gold { color: #B48B34; }
        .bg-polri-gold { background-color: #B48B34; }
    </style>
</head>
<body class="bg-black text-white min-h-screen flex flex-col">

    <nav class="bg-black border-b border-gray-900 px-10 py-4 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></div>
            <h1 class="font-bold text-xs uppercase tracking-[0.3em] text-gray-500">Mode Edit Data</h1>
        </div>
        <a href="{{ route('gallery.index') }}" class="text-[10px] font-bold text-gray-400 hover:text-white transition uppercase tracking-widest">
            ← Batal & Kembali
        </a>
    </nav>

    <div class="flex-grow flex items-center justify-center p-6">
        <div class="w-full max-w-xl bg-[#0a0a0a] border border-gray-900 p-8 md:p-12 shadow-2xl">
            
            <div class="mb-10 text-center">
                <p class="text-polri-gold text-[10px] font-bold tracking-[0.5em] uppercase mb-2">Manajemen Konten</p>
                <h2 class="text-3xl font-black text-white uppercase tracking-tighter">Edit Foto</h2>
                <div class="w-12 h-1 bg-polri-gold mx-auto mt-4"></div>
            </div>

            <form action="{{ route('gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT') <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 ml-1">Judul Kegiatan</label>
                    <input type="text" name="title" value="{{ $gallery->title }}" required
                           class="w-full bg-black border border-gray-800 px-4 py-3 text-sm text-white focus:outline-none focus:border-polri-gold transition-all">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 ml-1">Deskripsi</label>
                    <textarea name="description" rows="4" required
                              class="w-full bg-black border border-gray-800 px-4 py-3 text-sm text-white focus:outline-none focus:border-polri-gold transition-all resize-none">{{ $gallery->description }}</textarea>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 ml-1">Gambar Saat Ini</label>
                    <div class="mb-4 border border-gray-800 p-2 w-40">
                        <img src="{{ asset('storage/' . $gallery->image) }}" class="w-full grayscale">
                    </div>
                    
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 ml-1">Ganti Gambar (Opsional)</label>
                    <div class="relative group">
                        <input type="file" name="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="w-full bg-black border border-dashed border-gray-800 px-4 py-6 text-center group-hover:border-polri-gold transition-all">
                            <span class="text-gray-500 text-[10px] uppercase tracking-widest">Pilih file baru jika ingin mengganti</span>
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" 
                            class="w-full bg-white text-black font-black text-[11px] uppercase tracking-[0.3em] py-4 hover:bg-polri-gold hover:text-white transition-all duration-300">
                        Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>