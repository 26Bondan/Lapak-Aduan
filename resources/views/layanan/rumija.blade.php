<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RUMIJA - DPU Banyumas</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- CDN Tailwind CSS agar langsung rapi --}}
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
        RUMIJA
    </h1>

    <div class="mt-4 h-1 w-20 rounded-full bg-yellow-400"></div>

    {{-- POSTER / INFOGRAFIS RUMIJA --}}
    <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 p-2">
        <img src="{{ asset('images/rumija.png') }}" 
             alt="Poster RUMIJA Dinas PU Banyumas" 
             class="h-auto w-full rounded-xl object-contain">
    </div>

    {{-- KONTEN TEKS SESUAI GAMBAR --}}
    <div class="mt-8 space-y-5 text-sm leading-relaxed text-slate-700 sm:text-base">
        <p class="font-semibold text-slate-900 text-base sm:text-lg">
            Dulur PU, sudah tahu apa itu RUMIJA? 🗺️
        </p>

        <p>
            <strong>Ruang Milik Jalan (RUMIJA)</strong> bukan ruang bebas untuk digunakan. Setiap pemanfaatannya harus tetap menjaga fungsi jalan, keselamatan, drainase, konstruksi, serta rencana pengembangan jalan.
        </p>

        <div class="rounded-2xl bg-slate-50 p-5 border border-slate-200">
            <p class="font-bold text-slate-900 mb-3">📍 Jenis pemanfaatan RUMIJA antara lain:</p>
            <ul class="space-y-2 text-sm text-slate-700 pl-2">
                <li class="flex items-center gap-2">• Tiang kabel / SFO</li>
                <li class="flex items-center gap-2">• Kabel bawah tanah</li>
                <li class="flex items-center gap-2">• Akses masuk / penurunan trotoar</li>
                <li class="flex items-center gap-2">• Bangunan reklame</li>
                <li class="flex items-center gap-2">• Pipa distribusi PDAM</li>
            </ul>
        </div>

        <div class="rounded-2xl bg-blue-50/70 p-5 border border-blue-100 space-y-3">
            <p class="font-semibold text-blue-950">
                💡 Untuk pemanfaatan RUMIJA, diperlukan <strong>Rekomendasi Teknis</strong> dari Dinas Pekerjaan Umum Kabupaten Banyumas sesuai ketentuan.
            </p>
            <p class="text-sm text-slate-700">
                Pelayanan mudah, transparan, terukur, dan berintegritas dengan biaya pelayanan <strong>Rp0,-</strong> serta waktu pelayanan maksimal <strong>9 hari kerja</strong> setelah persyaratan dinyatakan lengkap dan benar.
            </p>
        </div>

        <div class="mt-6 border-t border-slate-100 pt-5">
            <h3 class="font-bold text-slate-900 text-base">Informasi & Kontak Layanan:</h3>
            <ul class="mt-2 space-y-2 text-sm text-slate-600">
                <li><strong>📍 Alamat Kantor:</strong> Jl. Jenderal Gatot Subroto No. III-5, Purwokerto</li>
                <li><strong>☎ Telepon Kantor:</strong> (0281) 638027</li>
                <li><strong>🕒 Jam Operasional:</strong> Senin – Kamis (07.30 – 15.30 WIB), Jumat (07.30 – 15.00 WIB)</li>
            </ul>
        </div>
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