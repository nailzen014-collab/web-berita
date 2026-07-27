@extends('main')
@include('Berita.landing_page')
@section('welcome')
<section id="Berita" class="scroll-mt-24 bg-gray-950 py-24 text-white">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <h1 class="text-4xl font-bold text-white mb-3">Berita Pesat</h1>
        <p class="text-gray-300 text-lg mb-8">Welcome to the news site!</p>

        <a href="{{ route('create') }}"
            class="inline-block bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-6 py-3 rounded-lg transition-colors duration-200 mb-12">
            + Create a new article
        </a>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6 text-left">
            @foreach ($dataBerita as $index => $berita)
                <div class="berita-card bg-slate-900 border border-white/10 rounded-2xl shadow-md p-6 transition-all duration-300 hover:-translate-y-1 hover:border-indigo-400 hover:shadow-indigo-500/20 {{ $index >= 4 ? 'hidden' : '' }}">
                    <h2 class="text-xl font-bold text-white mb-2">{{ $berita->judulBerita }}</h2>
                    <p class="text-gray-400 mb-4 line-clamp-3">{{ $berita->isiBerita }}</p>
                    <p class="text-sm text-gray-500">By {{ $berita->author }} on {{ $berita->tanggalTerbit }}</p>
                </div>
            @endforeach
        </div>

        @if ($dataBerita->count() > 4)
            <div class="mt-10 mb-6 flex justify-center">
                <button id="toggle-berita"
                    class="rounded-full border border-indigo-400 px-6 py-2.5 text-sm font-semibold text-indigo-300 transition hover:bg-indigo-500 hover:text-white">
                    Tampilkan Lebih Banyak
                </button>
            </div>
        @endif

    </div>

    @include('Berita.profile')

</section>

<script>
    const toggleBtn = document.getElementById('toggle-berita');

    toggleBtn?.addEventListener('click', function () {
        const hiddenCards = document.querySelectorAll('.berita-card.hidden');
        const isExpanded = hiddenCards.length === 0;

        if (isExpanded) {
            // Balik ke tampilan awal (collapse)
            document.querySelectorAll('.berita-card').forEach((card, index) => {
                if (index >= 4) card.classList.add('hidden');
            });
            this.textContent = 'Tampilkan Lebih Banyak';
            document.getElementById('Berita').scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
            // Expand semua
            hiddenCards.forEach(card => card.classList.remove('hidden'));
            this.textContent = 'Tampilkan Lebih Sedikit';
        }
    });
</script>
@endsection
   