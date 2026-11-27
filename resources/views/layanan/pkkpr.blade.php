<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PKKPR</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    {{-- HEADER SEDERHANA --}}
    <header class="sticky top-0 z-50 bg-white text-slate-800 shadow-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 sm:px-10">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Dinas PU Banyumas" class="h-12 w-12 object-contain">
                <div>
                    <div class="text-sm font-extrabold leading-tight text-slate-900 sm:text-base">
                        DINAS PEKERJAAN UMUM
                    </div>
                    <p class="text-xs font-medium text-slate-500">Kabupaten Banyumas</p>
                </div>
            </a>

            <a href="{{ route('home') }}" class="rounded-xl bg-blue-900 px-4 py-2 text-sm font-bold text-white transition hover:bg-blue-800">
                Beranda
            </a>
        </div>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="mx-auto max-w-7xl px-6 py-12 sm:px-10">
        <div class="grid gap-10 lg:grid-cols-3">
            
            {{-- KOLOM KIRI: KONTEN UTAMA --}}
            <div class="lg:col-span-2">
                <article class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-10">
                    <span class="inline-block rounded-full bg-blue-100 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-blue-900">
                        Pelayanan Publik
                    </span>

                    <h1 class="mt-4 text-2xl font-extrabold leading-snug text-slate-900 sm:text-4xl">
                        PKKPR
                    </h1>

                    <div class="mt-4 h-1 w-20 rounded-full bg-yellow-400"></div>

                    {{-- INTRO --}}
                    <p class="mt-6 text-sm leading-relaxed text-slate-700 sm:text-base">
                        Simak informasi lengkap mengenai layanan <strong>KKPR Berusaha</strong>, <strong>KKPR Usaha Mikro Risiko Rendah</strong>, dan <strong>PKKPR Non Berusaha</strong> beserta syarat dan alur pengajuannya pada poster resmi berikut.
                    </p>

                    {{-- POSTER / INFOGRAFIS PKKPR (Berjejer ke Samping di Laptop) --}}
<div class="mt-8 grid gap-6 sm:grid-cols-2">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 p-2">
        <img src="{{ asset('images/pkkpr 1.png') }}" 
             alt="Poster KKPR Usaha Mikro Risiko Rendah" 
             class="h-auto w-full rounded-xl object-contain">
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 p-2">
        <img src="{{ asset('images/pkkpr 2.png') }}" 
             alt="Poster KKPR Non Berusaha" 
             class="h-auto w-full rounded-xl object-contain">
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 p-2">
        <img src="{{ asset('images/pkkpr 3.png') }}" 
             alt="Poster KKPR Non Berusaha" 
             class="h-auto w-full rounded-xl object-contain">
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 p-2">
        <img src="{{ asset('images/pkkpr 4.jpeg') }}" 
             alt="Poster KKPR Non Berusaha" 
             class="h-auto w-full rounded-xl object-contain">
    </div>
</div>

                    {{-- INFORMASI KONTAK --}}
                    <div class="mt-8 rounded-2xl bg-blue-50/70 p-6 border border-blue-100">
                        <h3 class="font-bold text-blue-950 text-lg">Informasi & Konsultasi Layanan:</h3>
                        <ul class="mt-3 space-y-2.5 text-sm text-slate-700">
                            <li><strong>📍Alamat Kantor:</strong> Jl. Jenderal Gatot Subroto No. III-5, Purwokerto[cite: 9]</li>
                            <li><strong>☎ Telepon Kantor:</strong> (0281) 638027</li>
                            <li><strong>🕒Jam Operasional:</strong> Senin – Kamis (07.30 – 15.30 WIB), Jumat (07.30 – 15.00 WIB)</li>
                        </ul>
                    </div>
                </article>
            </div>

            {{-- KOLOM KANAN: SIDEBAR LAYANAN LAINNYA --}}
            <aside class="space-y-6">
                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <h2 class="flex items-center gap-2 text-base font-extrabold uppercase tracking-wider text-slate-900">
                        <span class="h-2.5 w-2.5 rounded-full bg-yellow-400"></span>
                        Layanan Publik Lainnya
                    </h2>

                    <div class="mt-5 divide-y divide-slate-100 text-sm font-semibold text-slate-700">
    <a href="{{ route('layanan.limbah') }}" 
       class="flex items-start gap-2 py-3 transition {{ request()->routeIs('layanan.limbah') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">
        <span>•</span>
        <span>Penyedotan & Pengolahan Limbah Domestik</span>
    </a>

    <a href="{{ route('layanan.rumija') }}" 
       class="flex items-start gap-2 py-3 transition {{ request()->routeIs('layanan.rumija') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">
        <span>•</span>
        <span>RUMIJA</span>
    </a>

    <a href="{{ route('layanan.pkkpr') }}" 
       class="flex items-start gap-2 py-3 transition {{ request()->routeIs('layanan.pkkpr') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">
        <span>•</span>
        <span>PKKPR</span>
    </a>

    <a href="{{ route('layanan.toilet') }}" 
       class="flex items-start gap-2 py-3 transition {{ request()->routeIs('layanan.toilet') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">
        <span>•</span>
        <span>Penyewaan Mobil Toilet</span>
    </a>

    <a href="{{ route('layanan.laporan') }}" 
       class="flex items-start gap-2 py-3 transition {{ request()->routeIs('layanan.laporan') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">
        <span>•</span>
        <span>Laporan Permohonan Informasi Publik</span>
    </a>

    <a href="{{ route('layanan.maklumat') }}" 
       class="flex items-start gap-2 py-3 transition {{ request()->routeIs('layanan.maklumat') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">
        <span>•</span>
        <span>Maklumat dan Standar Pelayanan DPU Banyumas</span>
    </a>

    <a href="{{ route('layanan.sippn') }}" 
       class="flex items-start gap-2 py-3 transition {{ request()->routeIs('layanan.sippn') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">
        <span>•</span>
        <span>SIPPN</span>
    </a>

    <a href="{{ route('layanan.rekomtek') }}" 
       class="flex items-start gap-2 py-3 transition {{ request()->routeIs('layanan.rekomtek') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">
        <span>•</span>
        <span>Layanan Rekomtek Peil Banjir</span>
    </a>

    <a href="{{ route('layanan.aset') }}" 
       class="flex items-start gap-2 py-3 transition {{ request()->routeIs('layanan.aset') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">
        <span>•</span>
        <span>Layanan Pemakaian Aset</span>
    </a>
</div>
                </div>
            </aside>

        </div>
    </main>

</body>
</html>