<footer class="bg-[#234315] text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 md:grid-cols-[1.4fr_0.8fr_1fr] md:py-12 lg:px-8">
        <div>
            <a href="{{ route('home') }}" class="text-2xl font-bold tracking-tight text-white">KantinKu</a>
            <p class="mt-3 max-w-sm text-sm leading-6 text-green-100">
                Temukan pilihan menu kantin, cek informasi hidangan, dan lihat informasi terbaru kantin sekolah.
            </p>
        </div>

        <nav aria-label="Navigasi footer" class="space-y-3">
            <h2 class="text-sm font-bold uppercase tracking-wider text-white">Jelajahi</h2>
            <a href="{{ route('home') }}" class="block text-sm text-green-100 transition hover:text-white">Beranda</a>
            <a href="{{ route('menu.semua') }}" class="block text-sm text-green-100 transition hover:text-white">Menu Kantin</a>
            <a href="{{ route('tentang') }}" class="block text-sm text-green-100 transition hover:text-white">Tentang KantinKu</a>
        </nav>

        <div>
            <h2 class="text-sm font-bold uppercase tracking-wider text-white">Informasi</h2>
            <p class="mt-3 text-sm leading-6 text-green-100">
                Jam operasional dan pengumuman kantin dapat dilihat di halaman beranda.
            </p>
        </div>
    </div>

    <div class="border-t border-white/15">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-4 text-xs text-green-100 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <p>&copy; {{ date('Y') }} KantinKu. Informasi menu kantin sekolah.</p>
            <a href="{{ route('home') }}" class="transition hover:text-white">Kembali ke beranda</a>
        </div>
    </div>
</footer>
