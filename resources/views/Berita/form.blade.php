<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

        <a href="{{ route('index') }}" class="fixed top-4 right-4 z-50 rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
            Back to Home
        </a>
    <section class="scroll-mt-24 bg-gray-900 py-24 text-white">

<div class="max-w-2xl mx-auto px-6 py-12">
    <h1 class="text-2xl font-semibold text-white mb-8">Form Berita</h1>

    <form action="{{ route('store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div>
            <label for="judul" class="block text-sm/6 font-medium text-white">Judul</label>
            <div class="mt-2">
                <input type="text" name="judulBerita" id="judul"
                    class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
                    required>
            </div>
        </div>

        <div>
            <label for="isi" class="block text-sm/6 font-medium text-white">Isi</label>
            <div class="mt-2">
                <textarea name="isiBerita" id="isi" rows="5"
                    class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
                    required></textarea>
            </div>
        </div>

        <div>
            <label for="penulis" class="block text-sm/6 font-medium text-white">Penulis</label>
            <div class="mt-2">
                <input type="text" name="author" id="penulis"
                    class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
                    required>
            </div>
        </div>

        <div>
            <label for="tanggal" class="block text-sm/6 font-medium text-white">Tanggal</label>
            <div class="mt-2">
                <input type="date" name="tanggalTerbit" id="tanggal"
                    class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 [color-scheme:dark] focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
                    required>
            </div>
        </div>

        <div>
            <label for="gambar" class="block text-sm/6 font-medium text-white">Gambar</label>
            <div class="mt-2 flex justify-center rounded-lg border border-dashed border-white/25 px-6 py-8">
                <div class="text-center">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="mx-auto size-10 text-gray-600">
                        <path d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z" clip-rule="evenodd" fill-rule="evenodd" />
                    </svg>
                    <div class="mt-3">
                        <label for="gambar" class="relative cursor-pointer rounded-md font-semibold text-indigo-400 hover:text-indigo-300">
                            <span>Upload gambar</span>
                            <input id="gambar" type="file" name="gambarBerita" class="sr-only">
                        </label>
                    </div>
                    <p class="text-xs/5 text-gray-400 mt-1">PNG, JPG, GIF hingga 2MB</p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-x-4 pt-2">
            <button type="button" class="text-sm/6 font-semibold text-white">Batal</button>
            <button type="submit"
                class="rounded-md bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                Submit
            </button>
        </div>
    </form>
</div>
</section>
</body>
</html>


