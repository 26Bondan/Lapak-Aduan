<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ</title>
    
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

    {{-- KONTEN UTAMA FAQ --}}
    <main class="mx-auto max-w-4xl px-6 py-12 sm:px-10">
        
        {{-- JUDUL HALAMAN --}}
        <div class="mb-12 text-center">
            <span class="inline-block rounded-full bg-blue-100 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-blue-900">
                Pusat Bantuan
            </span>
            <h1 class="mt-3 text-3xl font-extrabold text-slate-900 sm:text-4xl">
                Pertanyaan yang Sering Diajukan (FAQ)
            </h1>
            <div class="mx-auto mt-3 h-1 w-20 rounded-full bg-yellow-400"></div>
            <p class="mx-auto mt-4 max-w-2xl text-sm text-slate-600 sm:text-base">
                Temukan jawaban cepat seputar tata cara pengaduan infrastruktur, permohonan informasi publik, dan layanan teknis di Dinas Pekerjaan Umum Kabupaten Banyumas.
            </p>
        </div>

        {{-- DAFTAR PERTANYAAN (ACCORDION) --}}
        <div class="space-y-4">
            
            {{-- Item 1 --}}
            <details class="group rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition open:border-blue-500 open:shadow-md">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-slate-900 text-base">
                    <span>1. Bagaimana cara membuat aduan kerusakan jalan, jembatan, atau irigasi?</span>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs text-slate-600 transition group-open:rotate-180 group-open:bg-blue-900 group-open:text-white">
                        ▼
                    </span>
                </summary>
                <div class="mt-4 border-t border-slate-100 pt-4 text-sm leading-relaxed text-slate-600">
                    Anda dapat mengklik menu <strong>"Formulir Aduan"</strong> atau tombol <strong>"Buat Aduan"</strong> di beranda. Pastikan Anda sudah login menggunakan akun terdaftar, lalu isi formulir dengan melampirkan foto kondisi lapangan, titik lokasi/alamat yang jelas, serta deskripsi keluhan Anda.
                </div>
            </details>

            {{-- Item 2 --}}
            <details class="group rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition open:border-blue-500 open:shadow-md">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-slate-900 text-base">
                    <span>2. Bagaimana cara memantau perkembangan aduan atau permohonan yang sudah dikirim?</span>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs text-slate-600 transition group-open:rotate-180 group-open:bg-blue-900 group-open:text-white">
                        ▼
                    </span>
                </summary>
                <div class="mt-4 border-t border-slate-100 pt-4 text-sm leading-relaxed text-slate-600">
                    Setiap laporan atau permohonan yang masuk dapat dipantau status penanganannya melalui menu <strong>"Daftar Aduan"</strong> atau <strong>"Daftar Permohonan"</strong>, maupun melalui fitur pengecekan status menggunakan nomor tiket yang diberikan saat pengajuan selesai.
                </div>
            </details>

            {{-- Item 3 --}}
            <details class="group rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition open:border-blue-500 open:shadow-md">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-slate-900 text-base">
                    <span>3. Berapa lama waktu penyelesaian permohonan informasi publik?</span>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs text-slate-600 transition group-open:rotate-180 group-open:bg-blue-900 group-open:text-white">
                        ▼
                    </span>
                </summary>
                <div class="mt-4 border-t border-slate-100 pt-4 text-sm leading-relaxed text-slate-600">
                    Berdasarkan rekapitulasi standar pelayanan Dinas Pekerjaan Umum Kabupaten Banyumas, rata-rata waktu penyelesaian permohonan informasi publik berkisar antara <strong>2 hingga 4 hari kerja</strong>, tergantung kelengkapan berkas dan jenis data yang dimohonkan.
                </div>
            </details>

            {{-- Item 4 --}}
            <details class="group rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition open:border-blue-500 open:shadow-md">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-slate-900 text-base">
                    <span>4. Apakah pengajuan aduan dan permohonan informasi dikenakan biaya?</span>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs text-slate-600 transition group-open:rotate-180 group-open:bg-blue-900 group-open:text-white">
                        ▼
                    </span>
                </summary>
                <div class="mt-4 border-t border-slate-100 pt-4 text-sm leading-relaxed text-slate-600">
                    <strong>Tidak (Gratis).</strong> Seluruh layanan penyampaian aduan masyarakat dan permohonan informasi publik melalui portal LAPAK DPU Banyumas tidak dipungut biaya apa pun. *(Untuk layanan teknis tertentu seperti penyewaan mobil toilet atau penyedotan limbah berlaku tarif retribusi resmi sesuai Perda)*.
                </div>
            </details>

            {{-- Item 5 --}}
            <details class="group rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition open:border-blue-500 open:shadow-md">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-slate-900 text-base">
                    <span>5. Di mana saya bisa melihat syarat layanan teknis seperti RUMIJA, PKKPR, atau Mobil Toilet?</span>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs text-slate-600 transition group-open:rotate-180 group-open:bg-blue-900 group-open:text-white">
                        ▼
                    </span>
                </summary>
                <div class="mt-4 border-t border-slate-100 pt-4 text-sm leading-relaxed text-slate-600">
                    Anda dapat membuka menu dropdown <strong>"Layanan Publik"</strong> di bagian atas halaman beranda, lalu pilih layanan yang diinginkan (seperti RUMIJA, PKKPR, Penyedotan Limbah Domestik, Penyewaan Mobil Toilet, Rekomtek Peil Banjir, atau Aset Irigasi) untuk melihat syarat, alur, dan kontak resminya.
                </div>
            </details>

        </div>

        {{-- KOTAK BANTUAN TAMBAHAN --}}
        <div class="mt-12 rounded-3xl bg-blue-950 p-8 text-center text-white shadow-lg">
            <h2 class="text-xl font-extrabold sm:text-2xl">Masih memiliki pertanyaan lain?</h2>
            <p class="mx-auto mt-2 max-w-xl text-sm text-blue-200">
                Hubungi langsung layanan informasi Dinas Pekerjaan Umum Kabupaten Banyumas pada jam kerja (Senin – Jumat).
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-4">
                <a href="{{ route('aduan.create') }}" class="rounded-xl bg-yellow-400 px-6 py-3 text-sm font-bold text-blue-950 transition hover:bg-yellow-300">
                    📢 Buat Aduan Sekarang
                </a>
                <a href="{{ route('home') }}#kontak" class="rounded-xl border border-blue-400 px-6 py-3 text-sm font-bold text-white transition hover:bg-blue-900">
                    📞 Lihat Kontak Dinas
                </a>
            </div>
        </div>

    </main>

</body>
</html>