<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPPN - DPU Banyumas</title>
    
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
                    
                    {{-- JUDUL UTAMA --}}
                    <h1 class="text-3xl font-extrabold text-blue-950 sm:text-4xl">
                        SIPPN
                    </h1>
                    <div class="mt-3 h-1 w-16 rounded-full bg-yellow-400"></div>

                    {{-- BANNER ILUSTRASI SIPPN --}}
                    {{-- Catatan: Simpan gambar banner ke public/images/sippn-banner.png --}}
                    <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200/80 bg-slate-50 p-3 shadow-inner">
                        <img src="{{ asset('images/SIPPN.jpg') }}" 
                             alt="Banner SIPPN" 
                             class="h-auto w-full rounded-xl object-contain">
                    </div>

                    {{-- PARAGRAF PENJELASAN SESUAI GAMBAR --}}
                    <div class="mt-8 space-y-4 text-sm leading-relaxed text-slate-700 sm:text-base">
                        <p>
                            Platform elektronik yang menyediakan informasi terkait layanan publik dari berbagai instansi pemerintah. SIPP bertujuan untuk memudahkan masyarakat dalam mengakses informasi dan layanan publik secara cepat, akurat, dan transparan.
                        </p>
                        <p>
                            Dasar hukum dari SIPP adalah UU No 25 Tahun 2009 tentang Pelayanan Publik dan PermenPANRB Nomor 13 Tahun 2017 tentang Pedoman Sistem Informasi Pelayanan Publik.
                        </p>
                        <p>
                            Sistem Informasi Pelayanan Publik Nasional (SIPPN) dikelola oleh Kementerian Pendayagunaan Aparatur Negara dan Reformasi Birokrasi (KemenPAN-RB) dengan tujuan mengintegrasikan berbagai SIPP baik yang dikelola pemerintah pusat maupun daerah. SIPPN dirancang untuk meningkatkan efektivitas dan efisiensi dalam penyelenggaraan layanan publik.
                        </p>

                        {{-- TOMBOL MENUJU PORTAL RESMI --}}
                        <div class="pt-4">
                            <a href="https://sippn.menpan.go.id/" target="_blank" 
                               class="inline-flex items-center gap-2 rounded-xl bg-blue-700 px-6 py-3.5 font-bold text-white shadow-md transition hover:bg-blue-800">
                                <span>🌐 Kunjungi Portal Resmi SIPPN</span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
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