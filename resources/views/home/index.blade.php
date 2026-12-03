@extends('layouts.app')

@section('title', 'KantinKu - Halaman Utama')

@section('content')

    <body class="bg-gray-50 text-gray-800">

        @include('layouts.navbar')

        <!-- CONTAINER UTAMA -->
        <div class="max-w-7xl mx-auto px-4 py-8 space-y-10">

            <!-- BANNER HERO -->
            <section
                class="relative isolate flex min-h-64 flex-col justify-center overflow-hidden rounded-2xl bg-[#4D8B31] px-7 py-9 shadow-lg sm:min-h-72 sm:px-10 md:px-12">
                <img src="{{ asset('images/kantin-banner.png') }}" alt=""
                    class="absolute inset-0 -z-20 h-full w-full object-cover object-center" aria-hidden="true">
                <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#4D8B31]/90 via-[#4D8B31]/70 to-[#4D8B31]/25"
                    aria-hidden="true"></div>

                <div class="relative z-10 max-w-2xl space-y-4">
                    <h1 class="text-3xl font-extrabold leading-tight text-white sm:text-4xl">
                        Selamat Datang di Kantin Sekolah!
                    </h1>
                    <p class="max-w-xl text-sm font-medium leading-6 text-white/90 sm:text-base">
                        Cek menu kantin hari ini dan temukan makanan favoritmu.
                    </p>
                    <a href="{{ route('menu.semua') }}"
                        class="inline-flex min-h-12 items-center gap-2 rounded-xl bg-white px-5 py-3 font-semibold text-[#4D8B31] shadow-sm transition hover:bg-white/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#4D8B31]">
                        Lihat Menu
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </section>

            <section aria-labelledby="cara-pesan-title" class="space-y-2 py-2 text-center">
                <div class="mx-auto max-w-2xl space-y-2 text-center">
                    <p class="text-sm font-bold uppercase tracking-[0.16em] text-[#4D8B31]">
                        Praktis dan mudah
                    </p>
                    <h2 id="cara-pesan-title" class="text-2xl font-bold text-gray-900 sm:text-3xl">
                        Temukan menu favoritmu
                    </h2>
                    <p class="text-sm leading-6 text-gray-600 sm:text-base">
                        Lihat pilihan menu dan informasinya sebelum menikmati hidangan di kantin.
                    </p>
                </div>
            </section>

            <section class="grid gap-5 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)]">
                <article class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-gray-500">Jam Operasional Hari Ini</p>
                            <h2 class="mt-1 text-xl font-bold text-gray-900">Kantin Sekolah</h2>
                        </div>
                        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm font-bold {{ $isOpenNow ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-700' }}">
                            <span class="h-2 w-2 rounded-full {{ $isOpenNow ? 'bg-green-600' : 'bg-red-600' }}" aria-hidden="true"></span>
                            {{ $isOpenNow ? 'Buka' : 'Tutup' }}
                        </span>
                    </div>
                    @if ($todaySchedule && !$todaySchedule->is_closed)
                        <p class="mt-4 text-sm text-gray-600">
                            {{ substr($todaySchedule->open_time, 0, 5) }}–{{ substr($todaySchedule->close_time, 0, 5) }}
                        </p>
                    @else
                        <p class="mt-4 text-sm text-gray-600">
                            {{ $todaySchedule ? 'Kantin libur hari ini.' : 'Jam operasional belum diatur.' }}
                        </p>
                    @endif
                </article>

                <article class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-bold text-gray-900">Informasi Kantin</h2>
                    @forelse ($announcements as $announcement)
                        <div class="{{ $loop->first ? 'mt-4' : 'mt-4 border-t border-gray-100 pt-4' }}">
                            <h3 class="font-semibold text-gray-900">{{ $announcement->title }}</h3>
                            <p class="mt-1 whitespace-pre-line text-sm leading-6 text-gray-600">{{ $announcement->body }}</p>
                        </div>
                    @empty
                        <p class="mt-3 text-sm text-gray-600">Belum ada informasi terbaru.</p>
                    @endforelse
                </article>
            </section>

            <!-- MENU TERBARU -->
            <div class="space-y-6 pt-2" id="menuBaru">

                <div class="flex justify-between items-center">

                    <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                         Menu Terbaru
                    </h2>

                    <a href="{{ route('menu.semua') }}" class="text-sm font-semibold text-amber-600 hover:text-amber-700">
                        Lihat Semua →
                    </a>

                </div>


                <!-- CARD MENU TERBARU -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

                    @forelse ($menuBaru as $menu)
                        <div onclick="showDetail(this)" data-name="{{ $menu->nama_menu }}" data-price="{{ $menu->harga }}"
                            data-foto="{{ $menu->foto
                                ? asset('storage/' . $menu->foto)
                                : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=300&auto=format&fit=crop' }}"
                            data-category="{{ $menu->kategori }}" data-status="{{ $menu->status }}"
                            data-stok="{{ $menu->stok }}"
                            data-description="{{ $menu->deskripsi ?? 'Deskripsi belum tersedia.' }}"
                            data-detail-url="{{ route('menu.detail', $menu) }}"
                            class="bg-white rounded-2xl overflow-hidden
                       border border-amber-300 shadow-sm
                       hover:shadow-lg hover:-translate-y-1
                       transition cursor-pointer relative">

                            <!-- BADGE NEW -->
                            <div
                                class="absolute top-3 left-3
                            bg-amber-500 text-white text-xs font-bold
                            px-3 py-1 rounded-full shadow z-10">
                                NEW
                            </div>
                            <div class="absolute right-3 top-3 z-20">
                                <x-favorite-button :menu="$menu" :favorite-menu-ids="$favoriteMenuIds" />
                            </div>


                            <!-- FOTO -->
                            <div class="h-48 w-full overflow-hidden">

                                <img src="{{ $menu->foto
                                    ? asset('storage/' . $menu->foto)
                                    : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=300&auto=format&fit=crop' }}"
                                    alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">

                            </div>


                            <!-- INFO -->
                            <div class="p-5 space-y-2">

                                <h3 class="font-bold text-gray-900 text-lg">
                                    {{ $menu->nama_menu }}
                                </h3>

                                <p class="text-lg font-semibold text-amber-500">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </p>

                                <span
                                    class="text-xs px-3 py-1
                        {{ $menu->status == 'Tersedia' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-600' }}
                        font-bold rounded-full inline-block">

                                    {{ $menu->status }}

                                </span>

                                <div class="flex items-center justify-between gap-3 pt-2">
                                    <a href="{{ route('menu.detail', $menu) }}" onclick="event.stopPropagation()"
                                        class="text-xs font-semibold text-amber-700 hover:underline">
                                        @if ($menu->reviews_count > 0)
                                            <span class="inline-flex items-center gap-1">
                                                <svg class="h-3.5 w-3.5 fill-amber-500" viewBox="0 0 24 24"
                                                    aria-hidden="true">
                                                    <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" />
                                                </svg>
                                                {{ number_format((float) $menu->reviews_avg_rating, 1) }} ({{ $menu->reviews_count }}) · Ulasan
                                            </span>
                                        @else
                                            Lihat detail &amp; ulasan →
                                        @endif
                                    </a>
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-span-full bg-white rounded-2xl p-8 text-center">

                            <p class="text-gray-500">
                                Belum ada menu terbaru.
                            </p>

                        </div>
                    @endforelse

                </div>

            </div>

            <!-- MENU TERLARIS -->
            @if ($menuTerlaris->count() > 0)
                <div class="space-y-6 pt-2" id="menuTerlaris">

                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                             Menu Terlaris
                        </h2>

                        <a href="{{ route('menu.semua') }}"
                            class="text-sm font-semibold text-amber-600 hover:text-amber-700">
                            Lihat Semua →
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

                        @foreach ($menuTerlaris as $menu)
                            <div onclick="showDetail(this)" data-name="{{ $menu->nama_menu }}"
                                data-price="{{ $menu->harga }}"
                                data-foto="{{ $menu->foto
                                    ? asset('storage/' . $menu->foto)
                                    : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=300&auto=format&fit=crop' }}"
                                data-category="{{ $menu->kategori }}" data-status="{{ $menu->status }}"
                                data-stok="{{ $menu->stok }}"
                                data-description="{{ $menu->deskripsi ?? 'Deskripsi belum tersedia.' }}"
                                data-detail-url="{{ route('menu.detail', $menu) }}"
                                class="bg-white rounded-2xl overflow-hidden
                       border border-amber-300 shadow-sm
                       hover:shadow-lg hover:-translate-y-1
                       transition cursor-pointer relative">

                                <div
                                    class="absolute top-3 left-3
                            bg-red-500 text-white text-xs font-bold
                            px-3 py-1 rounded-full shadow z-10">
                                    TERLARIS
                                </div>
                                <div class="absolute right-3 top-3 z-20">
                                    <x-favorite-button :menu="$menu" :favorite-menu-ids="$favoriteMenuIds" />
                                </div>

                                <div class="h-48 w-full overflow-hidden">
                                    <img src="{{ $menu->foto
                                        ? asset('storage/' . $menu->foto)
                                        : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=300&auto=format&fit=crop' }}"
                                        alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                                </div>

                                <div class="p-5 space-y-2">

                                    <h3 class="font-bold text-gray-900 text-lg">
                                        {{ $menu->nama_menu }}
                                    </h3>

                                    <p class="text-lg font-semibold text-amber-500">
                                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </p>

                                    <span
                                        class="text-xs px-3 py-1
                        {{ $menu->status == 'Tersedia' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-600' }}
                        font-bold rounded-full inline-block">
                                        {{ $menu->status }}
                                    </span>

                                    <div class="flex items-center justify-between gap-3 pt-2">
                                        <a href="{{ route('menu.detail', $menu) }}" onclick="event.stopPropagation()"
                                            class="text-xs font-semibold text-amber-700 hover:underline">
                                            @if ($menu->reviews_count > 0)
                                                <span class="inline-flex items-center gap-1">
                                                    <svg class="h-3.5 w-3.5 fill-amber-500" viewBox="0 0 24 24"
                                                        aria-hidden="true">
                                                        <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" />
                                                    </svg>
                                                    {{ number_format((float) $menu->reviews_avg_rating, 1) }} ({{ $menu->reviews_count }}) · Ulasan
                                                </span>
                                            @else
                                                Lihat detail &amp; ulasan →
                                            @endif
                                        </a>
                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            @endif

            <!-- POPUP DETAIL MENU -->
            <div id="detailModal"
                class="fixed inset-0 z-[100] hidden items-center justify-center
                   bg-black/40 backdrop-blur-sm px-4 py-6">

                <div
                    class="bg-white w-full max-w-lg max-h-[90vh]
                       rounded-3xl shadow-2xl overflow-y-auto relative">

                    <!-- TOMBOL TUTUP -->
                    <button onclick="closeDetail()"
                        class="absolute top-4 right-4 z-20 bg-white
                           rounded-full w-10 h-10 shadow
                           text-gray-600 hover:bg-gray-100">
                        ✕
                    </button>


                    <!-- FOTO -->
                    <div class="h-44 sm:h-52 bg-gray-100">

                        <img id="detailFoto" src="" class="w-full h-full object-cover" alt="Foto menu">

                    </div>


                    <!-- INFORMASI -->
                    <div class="p-5 sm:p-6">

                        <div class="flex justify-between items-start gap-3">

                            <div>

                                <p class="text-sm text-amber-500 font-semibold">
                                    DETAIL MENU KANTINKU
                                </p>

                                <h2 id="detailNama" class="text-2xl font-bold text-gray-900 mt-2">
                                </h2>

                            </div>

                            <span id="detailStatus" class="px-4 py-2 rounded-full text-sm font-bold">
                            </span>

                        </div>


                        <p id="detailHarga" class="text-2xl font-semibold text-amber-500 mt-4">
                        </p>


                        <div class="border-t border-gray-100 my-6"></div>


                        <div class="grid grid-cols-3 gap-4">

                            <div>

                                <p class="text-sm text-gray-400 mb-1">
                                    Kategori
                                </p>

                                <p id="detailKategori" class="font-semibold text-gray-800">
                                </p>

                            </div>


                            <div>

                                <p class="text-sm text-gray-400 mb-1">
                                    Stok
                                </p>

                                <p id="detailStok" class="font-semibold text-gray-800">
                                </p>

                            </div>


                            <div>

                                <p class="text-sm text-gray-400 mb-1">
                                    Status
                                </p>

                                <p id="detailKetersediaan" class="font-semibold text-gray-800">
                                </p>

                            </div>

                        </div>


                        <div class="bg-amber-50 rounded-2xl p-5 mt-6">

                            <h3 class="font-bold text-gray-800 mb-2">
                                Tentang Menu
                            </h3>

                            <p id="detailDeskripsi" class="text-sm text-gray-600 leading-relaxed">
                            </p>

                        </div>

                        <a id="detailReviews" href="#"
                            class="mt-4 inline-flex min-h-10 items-center font-semibold text-amber-800 hover:underline">
                            Lihat rating dan ulasan →
                        </a>

                        <button onclick="closeDetail()"
                            class="w-full mt-6 bg-amber-500 hover:bg-amber-600
                               text-white font-bold py-3 rounded-xl transition">
                            Tutup
                        </button>

                    </div>

                </div>

            </div>


            <!-- JAVASCRIPT -->
            <script>
                function showDetail(element) {

                    const nama = element.dataset.name;
                    const harga = element.dataset.price;
                    const foto = element.dataset.foto;
                    const kategori = element.dataset.category;
                    const status = element.dataset.status;
                    const deskripsi = element.dataset.description;
                    const stok = element.dataset.stok;

                    document.getElementById('detailReviews').href = element.dataset.detailUrl;

                    document.getElementById('detailNama').textContent = nama;

                    document.getElementById('detailHarga').textContent =
                        'Rp ' + Number(harga).toLocaleString('id-ID');

                    document.getElementById('detailKategori').textContent =
                        kategori;

                    document.getElementById('detailStok').textContent =
                        stok + ' porsi';

                    document.getElementById('detailKetersediaan').textContent =
                        status;

                    document.getElementById('detailDeskripsi').textContent =
                        deskripsi;


                    const gambar = document.getElementById('detailFoto');

                    gambar.src = foto ||
                        'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600';


                    const badge = document.getElementById('detailStatus');

                    badge.textContent = status;

                    badge.className = status === 'Tersedia' ?
                        'px-4 py-2 rounded-full text-sm font-bold bg-emerald-100 text-emerald-700' :
                        'px-4 py-2 rounded-full text-sm font-bold bg-gray-200 text-gray-600';


                    const modal = document.getElementById('detailModal');

                    modal.classList.remove('hidden');
                    modal.classList.add('flex');

                }


                function closeDetail() {

                    const modal = document.getElementById('detailModal');

                    modal.classList.add('hidden');
                    modal.classList.remove('flex');

                }


                function filterMenu(kategori) {

                    const cards =
                        document.querySelectorAll('#menuHariIni .menu-card');

                    cards.forEach(card => {

                        if (
                            kategori === 'Semua' ||
                            card.dataset.category === kategori
                        ) {

                            card.classList.remove('hidden');

                        } else {

                            card.classList.add('hidden');

                        }

                    });


                    // RESET TOMBOL
                    document.getElementById('btnSemua').className =
                        'px-6 py-1.5 bg-white text-black font-bold rounded-full border border-gray-400 hover:bg-gray-100 transition';

                    document.getElementById('btnMakanan').className =
                        'px-6 py-1.5 bg-white text-black font-bold rounded-full border border-gray-400 hover:bg-gray-100 transition';

                    document.getElementById('btnMinuman').className =
                        'px-6 py-1.5 bg-white text-black font-bold rounded-full border border-gray-400 hover:bg-gray-100 transition';


                    // TOMBOL AKTIF
                    const tombolAktif = {
                        'Semua': 'btnSemua',
                        'Makanan': 'btnMakanan',
                        'Minuman': 'btnMinuman'
                    };


                    document.getElementById(tombolAktif[kategori]).className =
                        'px-6 py-1.5 bg-amber-400 text-white font-bold rounded-full border-2 border-amber-500 shadow-sm';

                }


                // KLIK DI LUAR POPUP = TUTUP
                document.getElementById('detailModal').addEventListener('click', function(e) {

                    if (e.target === this) {
                        closeDetail();
                    }

                });
            </script>

        </div>

        <x-footer />

    @endsection
