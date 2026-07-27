

@section('title', 'SMK Pesat')
@section('content')


<!-- Hero -->
<section id="hero" class="relative min-h-screen flex items-center justify-center bg-slate-900 text-white overflow-hidden">

    <div class="absolute top-1/4 -left-20 h-72 w-72 rounded-full bg-indigo-600/30 blur-3xl"></div>
    <div class="absolute bottom-1/4 -right-20 h-96 w-96 rounded-full bg-cyan-500/20 blur-3xl"></div>
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff08_1px,transparent_1px),linear-gradient(to_bottom,#ffffff08_1px,transparent_1px)] bg-[size:40px_40px]"></div>

    <div class="relative z-10 text-center px-6">

        <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-indigo-500/40 bg-indigo-500/10 px-4 py-1.5 text-sm text-indigo-300">
            <span class="h-2 w-2 rounded-full bg-green-400 animate-pulse"></span>
            Penerimaan Peserta Didik Baru Dibuka
        </div>

        <h1 class="text-5xl md:text-6xl font-bold mb-5 leading-tight">
            Selamat Datang di
            <span class="bg-gradient-to-r from-indigo-400 via-purple-400 to-cyan-400 bg-clip-text text-transparent">
                SMK Pesat
            </span>
        </h1>

        <p class="text-xl text-gray-300 mb-10">
            Sekolah Menengah Kejuruan <span class="text-indigo-400">|</span>
            Unggul <span class="text-indigo-400">|</span>
            Berkarakter <span class="text-indigo-400">|</span>
            Siap Kerja
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="#about"
                class="rounded-full bg-indigo-600 px-8 py-3 font-semibold transition-all duration-300 hover:-translate-y-1 hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-500/30">
                Tentang Sekolah
            </a>
            <a href="#contact"
                class="rounded-full border border-slate-600 px-8 py-3 font-semibold transition-all duration-300 hover:-translate-y-1 hover:border-indigo-400 hover:text-indigo-400">
                Hubungi Kami
            </a>
        </div>

        <div class="mt-20 flex justify-center animate-bounce">
            <i class="fa-solid fa-chevron-down text-2xl text-slate-500"></i>
        </div>

    </div>

</section>

<!-- About -->
<section id="about" class="scroll-mt-24 bg-gray-950 py-24 text-white">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-2">

            <div class="flex justify-center">
                <img
                    src="{{ asset('images/sekolah/gedung.png') }}"
                    alt="Gedung SMK Pesat"
                    class="h-80 w-80 rounded-3xl object-cover shadow-2xl ring-4 ring-indigo-500/20">
            </div>

            <div>
                <p class="mb-2 text-indigo-400 font-semibold tracking-widest uppercase">
                    Tentang Kami
                </p>

                <h2 class="mb-6 text-4xl font-bold">
                    Tentang <span class="text-indigo-500">SMK Pesat</span>
                </h2>

                <p class="mb-6 text-lg leading-8 text-gray-300">
                    SMK Pesat adalah sekolah menengah kejuruan yang berkomitmen
                    mencetak lulusan kompeten, siap kerja, dan berjiwa
                    kewirausahaan melalui program pembelajaran berbasis
                    <span class="font-semibold text-white">industri</span> dan
                    <span class="font-semibold text-white">teknologi terkini</span>.
                </p>

                <p class="mb-8 text-gray-400">
                    [GANTI: tambahkan visi/misi singkat atau sejarah sekolah di sini]
                </p>

                <div class="grid grid-cols-2 gap-6">
                    <div class="rounded-xl bg-gray-900 p-5 transition-all duration-300 hover:-translate-y-2 hover:bg-gray-800 hover:shadow-2xl hover:shadow-indigo-500/20 cursor-pointer">
                        <h3 class="text-3xl font-bold text-indigo-400">[GANTI]</h3>
                        <p class="text-gray-400">Jurusan</p>
                    </div>
                    <div class="rounded-xl bg-gray-900 p-5 transition-all duration-300 hover:-translate-y-2 hover:bg-gray-800 hover:shadow-2xl hover:shadow-indigo-500/20 cursor-pointer">
                        <h3 class="text-3xl font-bold text-indigo-400">[GANTI]</h3>
                        <p class="text-gray-400">Siswa Aktif</p>
                    </div>
                    <div class="rounded-xl bg-gray-900 p-5 transition-all duration-300 hover:-translate-y-2 hover:bg-gray-800 hover:shadow-2xl hover:shadow-indigo-500/20 cursor-pointer">
                        <h3 class="text-3xl font-bold text-indigo-400">[GANTI]</h3>
                        <p class="text-gray-400">Guru & Staf</p>
                    </div>
                    <div class="rounded-xl bg-gray-900 p-5 transition-all duration-300 hover:-translate-y-2 hover:bg-gray-800 hover:shadow-2xl hover:shadow-indigo-500/20 cursor-pointer">
                        <h3 class="text-3xl font-bold text-indigo-400">[GANTI]</h3>
                        <p class="text-gray-400">Mitra Industri</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Jurusan -->
<section id="jurusan" class="py-20 bg-slate-900">
    <div class="max-w-6xl mx-auto px-8">

        <h2 class="mb-12 text-center text-4xl font-bold text-indigo-400">
            Program Keahlian
        </h2>

        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

            <div class="group cursor-pointer rounded-2xl border border-slate-700 bg-slate-800 p-8 text-center transition-all duration-300 hover:-translate-y-3 hover:border-indigo-500 hover:bg-slate-700 hover:shadow-2xl hover:shadow-indigo-500/30">
                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-indigo-500 text-3xl transition-all duration-300 group-hover:scale-110">
                    <i class="fa-solid fa-code text-white"></i>
                </div>
                <h3 class="mb-3 text-xl font-bold text-white">
                    Rekayasa Perangkat Lunak
                </h3>
                <p class="text-sm leading-6 text-gray-400">
                    Program keahlian yang fokus pada pengembangan aplikasi,
                    website, dan pemrograman komputer.
                </p>
            </div>

            <div class="group cursor-pointer rounded-2xl border border-slate-700 bg-slate-800 p-8 text-center transition-all duration-300 hover:-translate-y-3 hover:border-indigo-500 hover:bg-slate-700 hover:shadow-2xl hover:shadow-indigo-500/30">
                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-indigo-500 text-3xl transition-all duration-300 group-hover:scale-110">
                    <i class="fa-solid fa-network-wired text-white"></i>
                </div>
                <h3 class="mb-3 text-xl font-bold text-white">
                    Teknik Komputer & Jaringan
                </h3>
                <p class="text-sm leading-6 text-gray-400">
                    Program keahlian yang membekali siswa kemampuan instalasi,
                    konfigurasi, dan perawatan jaringan komputer.
                </p>
            </div>

            <div class="group cursor-pointer rounded-2xl border border-slate-700 bg-slate-800 p-8 text-center transition-all duration-300 hover:-translate-y-3 hover:border-cyan-400 hover:bg-slate-700 hover:shadow-2xl hover:shadow-cyan-400/30">
                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-cyan-500 text-3xl transition-all duration-300 group-hover:scale-110">
                    <i class="fa-solid fa-camera-retro text-white"></i>
                </div>
                <h3 class="mb-3 text-xl font-bold text-white">
                    Multimedia
                </h3>
                <p class="text-sm leading-6 text-gray-400">
                    Program keahlian di bidang desain grafis, videografi,
                    fotografi, dan produksi konten kreatif.
                </p>
            </div>

          
        </div>
        <p class="mt-6 text-center text-sm text-gray-500">[GANTI: sesuaikan daftar jurusan dengan yang tersedia di SMK Pesat]</p>
    </div>
</section>

<!-- Prestasi --->
<!-- <section id="prestasi" class="scroll-mt-24 py-20 bg-gray-950 text-white">
    <div class="max-w-6xl mx-auto px-8">

        <h2 class="mb-12 text-center text-4xl font-bold text-indigo-400">
            Prestasi & Kegiatan
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">

    <div class="group rounded-2xl border border-indigo-500/40 bg-slate-900 p-6 text-center transition-all duration-300 hover:border-indigo-400 hover:shadow-2xl hover:shadow-indigo-500/40">
        <div class="mb-6 overflow-hidden rounded-xl border border-slate-700">
            <img src="{{ asset('images/prestasi/lkbb.png') }}" alt="Prestasi 1"
                class="h-56 w-full object-cover object-top bg-slate-800 transition-transform duration-300 group-hover:scale-105">
        </div>
        <h3 class="mb-3 text-2xl font-bold text-indigo-400">
            [GANTI: Nama Prestasi/Lomba]
        </h3>
        <p class="text-sm text-gray-400 mb-4">
            [GANTI: deskripsi singkat & tahun perolehan]
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3">
            <span class="rounded-full border border-indigo-400 px-4 py-1 text-xs font-bold text-indigo-300">Juara</span>
            <span class="rounded-full border border-indigo-400 px-4 py-1 text-xs font-bold text-indigo-300">Tingkat Kota</span>
        </div>
    </div>

    <div class="group rounded-2xl border border-indigo-500/40 bg-slate-900 p-6 text-center transition-all duration-300 hover:border-indigo-400 hover:shadow-2xl hover:shadow-indigo-500/40">
        <div class="mb-6 overflow-hidden rounded-xl border border-slate-700">
            <img src="{{ asset('images/prestasi/osis.png') }}" alt="Prestasi 2"
                class="h-56 w-full object-cover object-top bg-slate-800 transition-transform duration-300 group-hover:scale-105">
        </div>
        <h3 class="mb-3 text-2xl font-bold text-indigo-400">
            [GANTI: Nama Prestasi/Kegiatan]
        </h3>
        <p class="text-sm text-gray-400 mb-4">
            [GANTI: deskripsi singkat & tahun perolehan]
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3">
            <span class="rounded-full border border-indigo-400 px-4 py-1 text-xs font-bold text-indigo-300">Ekstrakurikuler</span>
        </div>
    </div>

    <div class="group rounded-2xl border border-indigo-500/40 bg-slate-900 p-6 text-center transition-all duration-300 hover:border-indigo-400 hover:shadow-2xl hover:shadow-indigo-500/40">
        <div class="mb-6 overflow-hidden rounded-xl border border-slate-700">
            <img src="{{ asset('images/prestasi/prestasi3.png') }}" alt="Prestasi 3"
                class="h-56 w-full object-cover object-top bg-slate-800 transition-transform duration-300 group-hover:scale-105">
        </div>
        <h3 class="mb-3 text-2xl font-bold text-indigo-400">
            [GANTI: Nama Prestasi/Kegiatan]
        </h3>
        <p class="text-sm text-gray-400 mb-4">
            [GANTI: deskripsi singkat & tahun perolehan]
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3">
            <span class="rounded-full border border-indigo-400 px-4 py-1 text-xs font-bold text-indigo-300">Juara</span>
        </div>
    </div>

    </div>
</section> -->

<!-- Akreditasi & Fasilitas (dulu: Sertifikat) -->
<!-- <section id="fasilitas" class="scroll-mt-24 py-20 bg-slate-900 text-white">
    <div class="max-w-6xl mx-auto px-8">

        <h2 class="mb-12 text-center text-4xl font-bold text-indigo-400">
            Fasilitas Sekolah
        </h2>

        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

            <div class="group relative overflow-hidden rounded-2xl border border-indigo-500/40 bg-slate-800 cursor-pointer transition-all duration-300 hover:border-indigo-400 hover:shadow-2xl hover:shadow-indigo-500/40">
                <img src="{{ asset('images/fasilitas/lab-komputer.png') }}" alt="Lab Komputer"
                    class="h-64 w-full object-cover">
                <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 bg-slate-950/90 p-6 text-center opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                    <h3 class="text-xl font-bold text-indigo-400">Laboratorium Komputer</h3>
                    <p class="text-xs leading-5 text-gray-400 mt-2">
                        [GANTI: deskripsi fasilitas]
                    </p>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-indigo-500/40 bg-slate-800 cursor-pointer transition-all duration-300 hover:border-indigo-400 hover:shadow-2xl hover:shadow-indigo-500/40">
                <img src="{{ asset('images/fasilitas/perpustakaan.png') }}" alt="Perpustakaan"
                    class="h-64 w-full object-cover">
                <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 bg-slate-950/90 p-6 text-center opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                    <h3 class="text-xl font-bold text-indigo-400">Perpustakaan</h3>
                    <p class="text-xs leading-5 text-gray-400 mt-2">
                        [GANTI: deskripsi fasilitas]
                    </p>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-indigo-500/40 bg-slate-800 cursor-pointer transition-all duration-300 hover:border-indigo-400 hover:shadow-2xl hover:shadow-indigo-500/40">
                <img src="{{ asset('images/fasilitas/workshop.png') }}" alt="Workshop"
                    class="h-64 w-full object-cover">
                <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 bg-slate-950/90 p-6 text-center opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                    <h3 class="text-xl font-bold text-indigo-400">Ruang Praktik / Workshop</h3>
                    <p class="text-xs leading-5 text-gray-400 mt-2">
                        [GANTI: deskripsi fasilitas]
                    </p>
                </div>
            </div>

        </div>
    </div>
</section> -->

<!-- Contact -->
<!-- <section id="contact" class="scroll-mt-24 py-24 bg-gray-950 text-white">
    <div class="max-w-4xl mx-auto px-8 text-center">

        <p class="mb-2 text-indigo-400 font-semibold tracking-widest uppercase">
            Hubungi Kami
        </p>

        <h2 class="mb-6 text-4xl md:text-5xl font-bold">
            Kontak
        </h2>

        <p class="mb-14 text-gray-400 max-w-xl mx-auto">
            Ingin bergabung atau punya pertanyaan seputar SMK Pesat?
            Hubungi kami melalui salah satu channel di bawah ini.
        </p>

        <div class="grid gap-6 sm:grid-cols-3">

            <a href="mailto:[GANTI: email sekolah]"
                class="group rounded-2xl border border-slate-700 bg-slate-900 p-8 transition-all duration-300 hover:-translate-y-2 hover:border-indigo-500 hover:shadow-2xl hover:shadow-indigo-500/20">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-indigo-500 transition-transform duration-300 group-hover:scale-110">
                    <i class="fa-solid fa-envelope text-xl text-white"></i>
                </div>
                <h3 class="mb-1 text-lg font-bold text-white">Email</h3>
                <p class="text-sm text-gray-400 break-all">[GANTI: email sekolah]</p>
            </a>

            <a href="https://wa.me/[GANTI: nomor WA sekolah]" target="_blank"
                class="group rounded-2xl border border-slate-700 bg-slate-900 p-8 transition-all duration-300 hover:-translate-y-2 hover:border-green-500 hover:shadow-2xl hover:shadow-green-500/20">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-green-500 transition-transform duration-300 group-hover:scale-110">
                    <i class="fa-brands fa-whatsapp text-2xl text-white"></i>
                </div>
                <h3 class="mb-1 text-lg font-bold text-white">WhatsApp</h3>
                <p class="text-sm text-gray-400">[GANTI: nomor WA sekolah]</p>
            </a>

            <a href="https://instagram.com/[GANTI: akun ig sekolah]" target="_blank"
                class="group rounded-2xl border border-slate-700 bg-slate-900 p-8 transition-all duration-300 hover:-translate-y-2 hover:border-pink-500 hover:shadow-2xl hover:shadow-pink-500/20">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-pink-500 transition-transform duration-300 group-hover:scale-110">
                    <i class="fa-brands fa-instagram text-xl text-white"></i>
                </div>
                <h3 class="mb-1 text-lg font-bold text-white">Instagram</h3>
                <p class="text-sm text-gray-400">@[GANTI: akun ig sekolah]</p>
            </a>

        </div>

        <p class="mt-10 text-sm text-gray-500">
            [GANTI: Alamat lengkap sekolah, kecamatan, kota]
        </p>

    </div>
</section> -->
@endsection
