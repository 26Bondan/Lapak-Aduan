<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LAPAK DINAS PEKERJAAN UMUM KABUPATEN BANYUMAS</title>

    {{-- Google Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

    {{-- ================= HEADER ================= --}}
    <header class="sticky top-0 z-50 bg-white text-slate-800 shadow-lg">
        <div class="mx-auto max-w-7xl px-6 sm:px-10">
            <div class="flex min-h-[110px] items-center justify-between gap-6">

                {{-- LOGO / IDENTITAS --}}
                <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-4">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Logo Dinas PU Banyumas"
                        class="h-14 w-14 shrink-0 object-contain sm:h-20 sm:w-auto"
                    >
                    <div class="min-w-0">
                        <div class="truncate text-base font-extrabold leading-tight text-slate-900 sm:text-lg md:text-xl">
                            <div>DINAS PEKERJAAN UMUM</div>
                            <div>KABUPATEN BANYUMAS</div>
                        </div>
                        <p class="mt-0.5 text-xs font-medium text-slate-500 sm:text-sm">
                            Pemerintah Kabupaten Banyumas
                        </p>
                    </div>
                </a>

                {{-- NAVIGASI DESKTOP --}}
                <nav class="hidden items-center gap-6 text-base font-semibold lg:flex">
                    <a href="#beranda" id="nav-beranda"
                       class="nav-link border-b-2 border-transparent py-8 text-slate-700 hover:border-blue-900 hover:text-blue-900 transition-all duration-200">
                        Beranda
                    </a>

                    <a href="{{ route('faq') }}" id="nav-faq"
   class="nav-link border-b-2 border-transparent py-8 text-slate-700 hover:border-blue-900 hover:text-blue-900 transition-all duration-200">
    FAQ
</a>

                    <a href="#profil" id="nav-profil"
                       class="nav-link border-b-2 border-transparent py-8 text-slate-700 hover:border-blue-900 hover:text-blue-900 transition-all duration-200">
                        Profil
                    </a>

                    <a href="#kontak" id="nav-kontak"
                       class="nav-link border-b-2 border-transparent py-8 text-slate-700 hover:border-blue-900 hover:text-blue-900 transition-all duration-200">
                        Kontak
                    </a>

                    {{-- Aduan (Teks ke bawah / multi-line) --}}
                    <a href="#layanan" id="nav-aduan"
                       class="nav-link flex flex-col text-center border-b-2 border-transparent py-6 text-slate-700 hover:border-blue-900 hover:text-blue-900 transition-all duration-200 leading-tight">
                        <span>Formulir</span>
                        <span>Aduan</span>
                    </a>

                    {{-- Permohonan Informasi (Teks ke bawah / multi-line) --}}
                    <a href="#layanan" id="nav-permohonan"
                       class="nav-link flex flex-col text-center border-b-2 border-transparent py-6 text-slate-700 hover:border-blue-900 hover:text-blue-900 transition-all duration-200 leading-tight">
                        <span>Permohonan</span>
                        <span>Informasi</span>
                    </a>

                    {{-- Pelayanan Publik (Dropdown) --}}
<div class="relative group">
    <button type="button"
            class="nav-link flex items-center gap-1 border-b-2 border-transparent py-8 text-slate-700 hover:border-blue-900 hover:text-blue-900 transition-all duration-200 font-semibold leading-tight">
        <span>Layanan Publik</span>
        <svg class="h-4 w-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    {{-- Kotak Menu Dropdown dengan max-h dan overflow-y-auto agar ada scroll --}}
    <div class="absolute right-0 z-50 invisible w-80 max-h-[70vh] overflow-y-auto rounded-xl border border-slate-100 bg-white p-2 text-slate-800 opacity-0 shadow-xl transition-all duration-200 group-hover:visible group-hover:opacity-100">
        <div class="space-y-1">
            <a href="{{ route('layanan.limbah') }}" class="block rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-slate-100 transition">
                Penyedotan dan Pengolahan Limbah Domestik
            </a>
            <a href="{{ route('layanan.rumija') }}" class="block rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-slate-100 transition">
                RUMIJA
            </a>
            <a href="{{ route('layanan.pkkpr') }}" class="block rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-slate-100 transition">
                PKKPR
            </a>
            <a href="{{ route('layanan.toilet') }}" class="block rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-slate-100 transition">
                Penyewaan Mobil Toilet
            </a>
            <a href="{{ route('layanan.laporan') }}" class="block rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-slate-100 transition">
                Laporan Permohonan Informasi Publik
            </a>
             <a href="{{ route('layanan.maklumat') }}" class="block rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-slate-100 transition">
                Maklumat dan Standar Pelayanan DPU Banyumas
            </a>
            <a href="{{ route('layanan.sippn') }}" class="block rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-slate-100 transition">
                SIPPN
            </a>
            <a href="{{ route('layanan.rekomtek') }}" class="block rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-slate-100 transition">
                Layanan Rekomtek Peil Banjir
            </a>
            <a href="{{ route('layanan.aset') }}" class="block rounded-lg px-4 py-2.5 text-sm font-semibold hover:bg-slate-100 transition">
                Layanan Pemakaian Aset Irigasi
            </a>
            
        </div>
    </div>
</div>

                    @auth
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                    class="rounded-xl bg-red-600 px-5 py-3 text-base font-bold text-white hover:bg-red-700 transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <div class="relative group">
                            <button type="button"
                                    class="flex items-center gap-2 rounded-xl border-2 border-yellow-400 px-5 py-3 text-base font-bold text-slate-900 hover:bg-yellow-400 hover:text-blue-950 transition">
                                <span>Registrasi</span>
                                <svg class="h-4 w-4 transition-transform group-hover:rotate-180"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div class="absolute right-0 z-50 mt-2 invisible w-56 rounded-xl border border-slate-100 bg-white p-2 text-slate-800 opacity-0 shadow-xl transition-all duration-200 group-hover:visible group-hover:opacity-100">
                                <a href="{{ route('register', ['role' => 'user']) }}"
                                   class="flex items-center gap-2.5 rounded-lg px-3 py-3 text-sm font-semibold hover:bg-slate-100 transition">
                                    <span>👤</span> Registrasi
                                </a>
                            </div>
                        </div>

                        <a href="{{ route('login') }}"
                           class="rounded-xl bg-yellow-400 px-6 py-3 text-base font-bold text-blue-950 hover:bg-yellow-300 transition">
                            Login
                        </a>
                    @endauth
                </nav>

               {{-- MENU MOBILE --}}
<details class="relative lg:hidden group">
    {{-- Tombol Ikon Hamburger (Gunakan z-50 agar selalu di atas dan mudah diklik) --}}
    <summary class="flex h-12 w-12 cursor-pointer list-none items-center justify-center rounded-lg border border-blue-700 bg-blue-900 text-white hover:bg-blue-800 focus:outline-none">
        <span class="sr-only">Buka menu</span>
        <svg class="h-6 w-6 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </summary>

    {{-- Kotak Menu Dropdown Mobile --}}
    <div class="absolute right-0 mt-3 w-[calc(100vw-2rem)] max-w-sm max-h-[80vh] overflow-y-auto rounded-2xl bg-white p-3 text-slate-800 shadow-2xl ring-1 ring-slate-200 z-50">
        <div class="space-y-0.5">
            <a href="#beranda"
               class="block rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-50">
                🏠 Beranda
            </a>

            <a href="{{ route('faq') }}"
   class="block rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-50">
    ❓ FAQ
</a>

            <a href="#profil"
               class="block rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-50">
                ℹ️ Profil
            </a>

            <a href="#kontak"
               class="block rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-50">
                📞 Kontak
            </a>

            <a href="{{ route('aduan.create') }}"
               class="block rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-50">
                📢 Formulir Aduan
            </a>

            <a href="{{ route('permohonan.create') }}"
               class="block rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-50">
                📄 Permohonan Informasi
            </a>

            {{-- Submenu Pelayanan Publik Mobile (Dengan Dropdown di dalamnya) --}}
            <div class="rounded-lg bg-slate-50 p-2 space-y-1 mt-1">
                <p class="px-3 py-1 text-xs font-bold uppercase tracking-wider text-slate-400">Pelayanan Publik</p>
                <a href="{{ route('layanan.limbah') }}" class="block rounded-lg px-3 py-1.5 text-xs font-medium hover:bg-white">Penyedotan & Pengolahan Limbah Domestik</a>
                <a href="{{ route('layanan.rumija') }}" class="block rounded-lg px-3 py-1.5 text-xs font-medium hover:bg-white">RUMIJA</a>
                <a href="{{ route('layanan.pkkpr') }}" class="block rounded-lg px-3 py-1.5 text-xs font-medium hover:bg-white">PKKPR</a>
                <a href="{{ route('layanan.toilet') }}" class="block rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-900 transition">Penyewaan Mobil Toilet</a>
                <a href="{{ route('layanan.laporan') }}" class="block rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-900 transition">Laporan Permohonan Informasi Publik</a>
                <a href="{{ route('layanan.maklumat') }}" class="block rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-900 transition">Maklumat dan Standar Pelayanan DPU Banyumas</a>
                <a href="{{ route('layanan.sippn') }}" class="block rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-900 transition">SIPPN</a>
                <a href="{{ route('layanan.rekomtek') }}" class="block rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-900 transition">Layanan Rekomtek Peil banjir</a>
                <a href="{{ route('layanan.aset') }}" class="block rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-900 transition">Layanan Pemakaian Aset Irigasi</a>
                
            </div>
        </div>

        <div class="my-3 border-t border-slate-200"></div>

        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="block w-full rounded-lg bg-red-600 px-4 py-2.5 text-center text-sm font-bold text-white hover:bg-red-700">
                    🚪 Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}"
               class="mb-2 block rounded-lg bg-yellow-400 px-4 py-2.5 text-center text-sm font-bold text-blue-950 hover:bg-yellow-300">
                🔐 Login
            </a>

            <a href="{{ route('register', ['role' => 'user']) }}"
               class="block rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold text-slate-900 hover:bg-slate-100">
                👤 Registrasi
            </a>
        @endauth
    </div>
</details>

            </div>
        </div>
    </header>

    {{-- ================= HERO / BERANDA ================= --}}
    <section id="beranda" class="relative overflow-hidden py-20 lg:py-24">
        <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-6 lg:grid-cols-2">
            
            {{-- Kolom Kiri: Teks --}}
            <div>
                <h1 class="text-5xl font-extrabold leading-tight text-slate-900 md:text-5xl">
                    Portal Layanan
                    <br>
                    <span class="text-blue-900">Dinas Pekerjaan Umum</span>
                    <br>
                    <span class="text-blue-900">Kabupaten Banyumas</span>
                </h1>

                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                    Akses layanan Dinas Pekerjaan Umum Kabupaten Banyumas dengan lebih mudah, cepat, transparan, dan terintegrasi.
                </p>
            </div>

            {{-- Kolom Kanan: Gambar / Banner --}}
            <div class="flex justify-center lg:justify-end">
                <div class="relative w-full max-w-xs overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-3 shadow-xl shadow-slate-200/50">
                    <img
                        src="{{ asset('images/poster.png') }}" 
                        alt="Banner Dinas PU Banyumas" 
                        class="h-auto w-full rounded-2xl object-cover">
                </div>
            </div>

        </div>
    </section>

    {{-- ================= LAYANAN KAMI ================= --}}
    <section id="layanan" class="relative px-6 py-20">
        <div class="mx-auto max-w-7xl">
            {{-- Header Layanan --}}
            <div class="mb-14 text-center">
                <span class="inline-block rounded-full bg-blue-100 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-blue-900">
                    Layanan Digital Terpadu
                </span>
                <h2 class="mt-3 text-3xl font-extrabold text-slate-900 md:text-4xl">
                    Pilihan Layanan Publik
                </h2>
                <div class="mx-auto mt-3 h-1 w-20 rounded-full bg-yellow-400"></div>
                <p class="mx-auto mt-4 max-w-2xl text-slate-600">
                    Kemudahan akses informasi dan pengaduan untuk masyarakat Kabupaten Banyumas secara transparan dan terintegrasi.
                </p>
            </div>

            {{-- Grid Kartu Layanan --}}
            <div class="mx-auto grid max-w-4xl gap-8 md:grid-cols-2">
                
                {{-- KARTU 1: LAPAK ADUAN --}}
                <div class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:border-blue-500 hover:shadow-2xl hover:shadow-blue-900/10">
                    <div class="relative">
                        <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-600 text-3xl text-white shadow-lg shadow-blue-600/30">
                            📢
                        </div>
                        <h3 class="mt-6 text-2xl font-bold text-slate-900">Lapak Aduan</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Sampaikan pengaduan, saran, atau keluhan infrastruktur jalan, jembatan, dan sarana umum wilayah Banyumas.
                        </p>
                    </div>

                    <div class="relative mt-8 flex flex-col gap-3">
                        @auth
                            @if(auth()->user()->role !== 'admin')
                                <a href="{{ route('aduan.create') }}" class="flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3.5 font-bold text-white shadow-md transition hover:bg-blue-800">
                                    <span>📢 Buat Aduan</span>
                                </a>
                            @endif
                        @else
                            <a href="{{ route('aduan.create') }}" class="flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3.5 font-bold text-white shadow-md transition hover:bg-blue-800">
                                <span>📢 Buat Aduan</span>
                            </a>
                        @endauth

                        <a href="{{ route('aduan.index') }}" class="flex items-center justify-center gap-2 rounded-xl border-2 border-slate-200 bg-slate-50 px-5 py-3 font-bold text-slate-700 transition hover:border-yellow-400 hover:bg-yellow-400 hover:text-blue-950">
                            <span>📋 Daftar Aduan</span>
                        </a>
                    </div>
                </div>

                {{-- KARTU 2: PERMOHONAN INFORMASI --}}
                <div class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:border-amber-500 hover:shadow-2xl hover:shadow-amber-900/10">
                    <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-amber-50 transition-transform duration-500 group-hover:scale-150"></div>

                    <div class="relative">
                        <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-500 text-3xl text-white shadow-lg shadow-amber-500/30">
                            ℹ️
                        </div>
                        <h3 class="mt-6 text-2xl font-bold text-slate-900">Permohonan Informasi</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Pengajuan permohonan informasi publik resmi terkait data teknis, dokumen, serta rencana kegiatan Dinas PU.
                        </p>
                    </div>

                    <div class="relative mt-8 flex flex-col gap-3">
                        @auth
                            @if(auth()->user()->role !== 'admin')
                                <a href="{{ route('permohonan.create') }}" class="flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3.5 font-bold text-white shadow-md transition hover:bg-blue-800">
                                    <span>ℹ️ Ajukan Permohonan</span>
                                </a>
                            @endif
                        @else
                            <a href="{{ route('permohonan.create') }}" class="flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3.5 font-bold text-white shadow-md transition hover:bg-blue-800">
                                <span>ℹ️ Ajukan Permohonan</span>
                            </a>
                        @endauth

                        <a href="{{ route('permohonan.index') }}" class="flex items-center justify-center gap-2 rounded-xl border-2 border-slate-200 bg-slate-50 px-5 py-3 font-bold text-slate-700 transition hover:border-yellow-400 hover:bg-yellow-400 hover:text-blue-950">
                            <span>📋 Daftar Permohonan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= STATISTIK ================= --}}
    <section class="relative z-10 -mt-10 px-6 pb-16">
        <div class="mx-auto max-w-4xl"> 
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                
                {{-- Aduan Masuk --}}
                <div class="group flex items-center gap-5 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/50 transition-all duration-300 hover:-translate-y-1 hover:border-blue-500 hover:shadow-blue-500/10">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-2xl text-blue-600 transition-transform duration-300 group-hover:scale-110">
                        📢
                    </div>
                    <div>
                        <p class="text-3xl font-black text-slate-900">
                            {{ \App\Models\Laporan::where('jenis_layanan', 'aduan')->count() }}
                        </p>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Aduan Masuk</p>
                    </div>
                </div>

                {{-- Permohonan Informasi --}}
                <div class="group flex items-center gap-5 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/50 transition-all duration-300 hover:-translate-y-1 hover:border-amber-500 hover:shadow-amber-500/10">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-2xl text-amber-600 transition-transform duration-300 group-hover:scale-110">
                        ℹ️
                    </div>
                    <div>
                        <p class="text-3xl font-black text-slate-900">
                            {{ $totalPermohonan ?? \App\Models\Permohonan::count() }}
                        </p>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Permohonan Informasi</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ================= PROFIL / TENTANG KAMI ================= --}}
    <section id="profil" class="relative px-6 py-20 overflow-hidden">
        {{-- Hiasan Elemen Dekoratif Latar Belakang --}}
        <div class="absolute top-1/2 left-0 -translate-y-1/2 -translate-x-1/2 h-96 w-96 rounded-full bg-blue-100/50 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 translate-x-1/3 h-96 w-96 rounded-full bg-yellow-100/50 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl">
            {{-- Header Profil --}}
            <div class="text-center">
                <span class="inline-block rounded-full bg-blue-100 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-blue-900">
                    Tentang Kami
                </span>
                <h2 class="mt-4 text-3xl font-extrabold text-slate-900 md:text-5xl">
                    Dinas Pekerjaan Umum <br class="hidden sm:inline">
                    <span class="text-blue-950">Kabupaten Banyumas</span>
                </h2>
                <div class="mx-auto mt-4 h-1.5 w-24 rounded-full bg-yellow-400"></div>
                
                <p class="mx-auto mt-6 max-w-3xl text-base leading-relaxed text-slate-600 md:text-lg">
                    Platform web terpadu resmi yang mengintegrasikan pengaduan masyarakat, permohonan informasi publik, dan pelayanan infrastruktur Dinas Pekerjaan Umum Kabupaten Banyumas dalam satu pintu secara efektif, cepat, dan transparan.
                </p>
            </div>

            {{-- Kartu Pilar Komitmen Kedinasan --}}
            <div class="mt-14 grid gap-6 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-7 shadow-sm transition hover:shadow-md">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-2xl">⚡</div>
                    <h3 class="mt-4 text-lg font-bold text-slate-900">Respon Cepat</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Penanganan laporan masyarakat diproses secara tanggap oleh tim teknis dinas.</p>
                </div>

                <div class="rounded-2xl border border-slate-200/80 bg-white p-7 shadow-sm transition hover:shadow-md">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-2xl">🔍</div>
                    <h3 class="mt-4 text-lg font-bold text-slate-900">Transparan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Pantau seluruh perkembangan status laporan dan permohonan secara real-time.</p>
                </div>

                <div class="rounded-2xl border border-slate-200/80 bg-white p-7 shadow-sm transition hover:shadow-md">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-2xl">🤝</div>
                    <h3 class="mt-4 text-lg font-bold text-slate-900">Terintegrasi</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Seluruh jenis pelayanan publik terhubung dalam satu portal resmi Kabupaten Banyumas.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FOOTER ================= --}}
    <footer id="kontak" class="bg-blue-950 text-white">
        <div class="mx-auto max-w-[85rem] px-6 sm:px-12 py-20 lg:py-24">
            <div class="grid gap-10 lg:grid-cols-3 lg:gap-12">
                
                {{-- KOLOM 1: IDENTITAS & MEDIA SOSIAL --}}
                <div class="space-y-6 flex flex-col justify-between pb-4">
                    <div>
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo Dinas PU Banyumas" class="h-14 w-14 rounded-lg object-contain">
                            <div>
                                <p class="font-extrabold text-sm sm:text-base tracking-wide">DINAS PEKERJAAN UMUM</p>
                                <p class="text-xs sm:text-sm font-semibold text-blue-300">KABUPATEN BANYUMAS</p>
                            </div>
                        </div>
                        
                        <div class="text-xs sm:text-sm leading-relaxed text-blue-200 space-y-1 mt-4">
                            <p class="font-bold text-white">Pemerintah Kabupaten Banyumas</p>
                            <p>Jl. Jend. Gatot Subroto III-5</p>
                            <p>Purwokerto, Banyumas, Jawa Tengah</p>
                            <p>Kode Pos 53116</p>
                            <p class="pt-2">Telp. (0281) 637038 | Faks. (0281) 638027</p>
                        </div>
                    </div>

                    {{-- Ikon Sosial Media dengan jarak mt-6 --}}
                    <div class="flex flex-wrap items-center gap-3 mt-8 mb-2">
                        {{-- Facebook --}}
                        <a href="https://facebook.com" target="_blank" class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-900/60 text-white hover:bg-blue-800 transition border border-blue-800/50">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>

                        {{-- Twitter / X --}}
                        <a href="https://x.com/pu_banyumas" target="_blank" class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-900/60 text-white hover:bg-blue-800 transition border border-blue-800/50">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>

                        {{-- YouTube --}}
                        <a href="https://www.youtube.com/@dinaspubanyumas709" target="_blank" class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-900/60 text-white hover:bg-blue-800 transition border border-blue-800/50">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>

                        {{-- Instagram --}}
                        <a href="https://www.instagram.com/dpubanyumas/" target="_blank" class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-900/60 text-white hover:bg-blue-800 transition border border-blue-800/50">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>

                        {{-- TikTok --}}
                        <a href="https://www.tiktok.com/@dpubanyumas" target="_blank" class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-900/60 text-white hover:bg-blue-800 transition border border-blue-800/50">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- KOLOM 2 LAYANAN--}}
                <div class="space-y-4">
    <h3 class="font-bold text-sm sm:text-base text-white tracking-wider uppercase border-b border-blue-900 pb-2">
        Layanan
    </h3>
    {{-- Bungkus dengan <ul> dan berikan class list-none (atau space-y-2.5) --}}
    <ul class="space-y-2.5 text-xs sm:text-sm text-blue-200">
        <li><a href="{{ route('aduan.index') }}" class="hover:text-white transition">Aduan</a></li>
        <li><a href="{{ route('permohonan.index') }}" class="hover:text-white transition">Permohonan Informasi</a></li>
        <li><a href="{{ route('home') }}#layanan" class="hover:text-white transition">Pelayanan Publik</a></li>
    </ul>
</div>

                {{-- KOLOM 3: JAM LAYANAN --}}
                <div class="space-y-4">
                    <h3 class="font-bold text-sm sm:text-base text-white tracking-wider uppercase border-b border-blue-900 pb-2">
                        Jam Layanan
                    </h3>
                    
                    <div class="rounded-2xl border border-blue-900/80 bg-blue-900/40 p-5 backdrop-blur-sm space-y-3 text-xs sm:text-sm text-white">
                        <div class="flex justify-between border-b border-blue-900/50 pb-2">
                            <span>Senin – Kamis</span>
                            <span class="font-bold text-white">07.30 – 14.30</span>
                        </div>
                        <div class="flex justify-between border-b border-blue-900/50 pb-2">
                            <span>Jumat</span>
                            <span class="font-bold text-white">07.30 – 14.30</span>
                        </div>
                        <div class="flex justify-between items-center pt-1">
                            <span>Sabtu – Minggu</span>
                            <span class="rounded-lg bg-amber-400/20 px-2.5 py-1 font-bold text-amber-300">Tutup</span>
                        </div>
                    </div>
                </div>

            </div>

            {{-- COPYRIGHT --}}
            <div class="mt-12 border-t border-blue-900 pt-6 text-center text-xs sm:text-sm text-blue-400">
                © {{ date('Y') }} Dinas Pekerjaan Umum Kabupaten Banyumas. Semua Hak Dilindungi.
            </div>
        </div>
    </footer>
</body>
</html>