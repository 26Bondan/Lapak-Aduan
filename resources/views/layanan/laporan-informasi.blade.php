<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Permohonan Informasi Publik - DPU Banyumas</title>
    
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
                ← Kembali ke Beranda
            </a>
        </div>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="mx-auto max-w-7xl px-6 py-12 sm:px-10">
        <div class="grid gap-10 lg:grid-cols-3">
            
            {{-- KOLOM KIRI: TABEL LAPORAN --}}
            <div class="lg:col-span-2">
                <article class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-10">
                    <span class="inline-block rounded-full bg-blue-100 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-blue-900">
                        Pelayanan Publik
                    </span>

                    <h1 class="mt-4 text-2xl font-extrabold leading-snug text-slate-900 sm:text-4xl">
                        Laporan Permohonan Informasi Publik
                    </h1>

                    <div class="mt-4 h-1 w-20 rounded-full bg-yellow-400"></div>

                    <p class="mt-6 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Rekapitulasi data permohonan informasi publik dan rata-rata waktu penyelesaian pada Dinas Pekerjaan Umum Kabupaten Banyumas Tahun 2025.
                    </p>

                    {{-- TABEL RESPONSIF --}}
                    <div class="mt-8 overflow-x-auto rounded-2xl border border-slate-200">
                        <table class="w-full border-collapse text-left text-sm">
                            <thead>
                                <tr class="bg-blue-950 text-white">
                                    <th class="border-b border-blue-900 px-4 py-3.5 font-bold">No</th>
                                    <th class="border-b border-blue-900 px-4 py-3.5 font-bold">Bulan</th>
                                    <th class="border-b border-blue-900 px-4 py-3.5 text-center font-bold">Jumlah Permintaan Informasi</th>
                                    <th class="border-b border-blue-900 px-4 py-3.5 text-center font-bold">Jumlah Pemohon</th>
                                    <th class="border-b border-blue-900 px-4 py-3.5 text-center font-bold">Rata-rata Waktu Penyelesaian (Hari Kerja)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-medium">1</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">Januari</td>
                                    <td class="px-4 py-3 text-center">4</td>
                                    <td class="px-4 py-3 text-center">4</td>
                                    <td class="px-4 py-3 text-center">3</td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-medium">2</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">Februari</td>
                                    <td class="px-4 py-3 text-center">3</td>
                                    <td class="px-4 py-3 text-center">3</td>
                                    <td class="px-4 py-3 text-center">2</td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-medium">3</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">Maret</td>
                                    <td class="px-4 py-3 text-center">5</td>
                                    <td class="px-4 py-3 text-center">5</td>
                                    <td class="px-4 py-3 text-center">4</td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-medium">4</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">April</td>
                                    <td class="px-4 py-3 text-center">2</td>
                                    <td class="px-4 py-3 text-center">2</td>
                                    <td class="px-4 py-3 text-center">2</td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-medium">5</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">Mei</td>
                                    <td class="px-4 py-3 text-center">4</td>
                                    <td class="px-4 py-3 text-center">4</td>
                                    <td class="px-4 py-3 text-center">3</td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-medium">6</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">Juni</td>
                                    <td class="px-4 py-3 text-center">3</td>
                                    <td class="px-4 py-3 text-center">3</td>
                                    <td class="px-4 py-3 text-center">3</td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-medium">7</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">Juli</td>
                                    <td class="px-4 py-3 text-center">5</td>
                                    <td class="px-4 py-3 text-center">5</td>
                                    <td class="px-4 py-3 text-center">2</td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-medium">8</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">Agustus</td>
                                    <td class="px-4 py-3 text-center">4</td>
                                    <td class="px-4 py-3 text-center">4</td>
                                    <td class="px-4 py-3 text-center">3</td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-medium">9</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">September</td>
                                    <td class="px-4 py-3 text-center">3</td>
                                    <td class="px-4 py-3 text-center">3</td>
                                    <td class="px-4 py-3 text-center">2</td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-medium">10</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">Oktober</td>
                                    <td class="px-4 py-3 text-center">4</td>
                                    <td class="px-4 py-3 text-center">4</td>
                                    <td class="px-4 py-3 text-center">4</td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-medium">11</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">November</td>
                                    <td class="px-4 py-3 text-center">2</td>
                                    <td class="px-4 py-3 text-center">2</td>
                                    <td class="px-4 py-3 text-center">2</td>
                                </tr>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-medium">12</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">Desember</td>
                                    <td class="px-4 py-3 text-center">1</td>
                                    <td class="px-4 py-3 text-center">1</td>
                                    <td class="px-4 py-3 text-center">2</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr class="bg-blue-50 font-extrabold text-blue-950">
                                    <td class="border-t-2 border-blue-200 px-4 py-3.5">Total</td>
                                    <td class="border-t-2 border-blue-200 px-4 py-3.5">2025</td>
                                    <td class="border-t-2 border-blue-200 px-4 py-3.5 text-center">40</td>
                                    <td class="border-t-2 border-blue-200 px-4 py-3.5 text-center">40</td>
                                    <td class="border-t-2 border-blue-200 px-4 py-3.5 text-center">2,7 Hari Kerja (Rata-rata)</td>
                                </tr>
                            </tfoot>
                        </table>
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