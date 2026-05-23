<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,600,800" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .police-stripe {
            background: repeating-linear-gradient(
                -45deg,
                #facc15,
                #facc15 10px,
                #171717 10px,
                #171717 20px
            );
        }
    </style>
</head>
<body class="bg-[#0a0a0a] text-zinc-100 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-[360px]">
        
        <div class="text-center mb-10">
            <div class="inline-block px-4 py-1 police-stripe rounded-sm mb-4 w-full opacity-80"></div>
            <h1 class="text-3xl font-extrabold tracking-tighter uppercase italic">
                Polisi <span class="text-yellow-400 font-black">Indonesia</span>
            </h1>
            <p class="text-zinc-500 text-[10px] tracking-[0.3em] uppercase mt-2 font-bold">
                Polisi Republik indonesia
            </p>
        </div>

        <div class="bg-[#121212] border border-zinc-800 p-8 rounded-2xl shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 right-0 w-12 h-12 bg-yellow-400 opacity-10 blur-2xl"></div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                
                <div class="space-y-2">
                    <label for="email" class="text-[10px] font-extrabold uppercase tracking-widest text-zinc-500 ml-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="nama@gmail.com" 
                        class="w-full bg-[#1a1a1a] border border-zinc-800 rounded-xl px-4 py-3.5 text-sm focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-all outline-none">
                </div>

                <div class="space-y-2">
                    <label for="password" class="text-[10px] font-extrabold uppercase tracking-widest text-zinc-500 ml-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required
                        placeholder="••••••••" 
                        class="w-full bg-[#1a1a1a] border border-zinc-800 rounded-xl px-4 py-3.5 text-sm focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-all outline-none">
                </div>

                <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-300 text-black font-black py-4 rounded-xl transition-all shadow-lg active:scale-[0.98] uppercase tracking-widest text-xs">
                    Masuk
                </button>
            </form>
        </div>

        <div class="mt-8 flex flex-col items-center gap-4">
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="text-xs font-bold text-zinc-400 hover:text-yellow-400 transition uppercase tracking-widest">
                    Belum punya akun? <span class="text-yellow-400 ml-1">Daftar</span>
                </a>
            @endif

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-[10px] font-bold text-zinc-600 hover:text-zinc-400 transition uppercase tracking-[0.2em]">
                    Lupa Kata Sandi?
                </a>
            @endif
        </div>

    </div>

</body>
</html>