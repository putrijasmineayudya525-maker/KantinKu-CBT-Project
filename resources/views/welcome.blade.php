<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KantinKu - Halaman Utama</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    @include('layouts.navbar')

    <!-- CONTAINER UTAMA -->
    <div class="max-w-6xl mx-auto px-4 py-8 space-y-10">

        <!-- BANNER HERO -->
        <div
            class="bg-gradient-to-r from-amber-400 to-amber-300 rounded-3xl p-8 md:p-10 flex flex-col md:flex-row items-center justify-between shadow-lg relative overflow-hidden">
            <div class="space-y-4 max-w-lg z-10">
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-tight">
                    Selamat Datang Di <br> Kantin Sekolah!
                </h1>
                <p class="text-amber-950 font-medium text-sm md:text-base">
                    Cek menu kantin hari ini dan temukan makanan favoritmu.
                </p>
                <div
                    class="inline-flex items-center space-x-2 bg-white/80 backdrop-blur px-4 py-1.5 rounded-full text-xs font-semibold text-amber-900 shadow-sm">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M16 3v4M8 3v4M3 10h18" />
                    </svg>
                    <span>{{ date('l, d F Y') }}</span>
                </div>
            </div>
            <div class="mt-6 md:mt-0 z-10">
                <img src="https://images.unsplash.com/photo-1626777552726-4a6b54c97e46?w=400&auto=format&fit=crop"
                    alt="Kantin"
                    class="w-56 h-44 object-cover rounded-2xl shadow-xl rotate-3 transform hover:rotate-0 transition duration-300">
            </div>
        </div>

        <!-- FILTER TAB & DAFTAR MENU -->
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    Menu Hari Ini
                </h2>
                <!-- Filter Buttons Sesuai Figma -->
                <div class="flex items-center space-x-2">
                    <button
                        class="px-6 py-1.5 bg-amber-400 text-white font-bold rounded-full border-2 border-amber-500 shadow-sm">Semua</button>
                    <button
                        class="px-6 py-1.5 bg-white text-black font-bold rounded-full border border-gray-400 hover:bg-gray-100 transition">Makanan</button>
                    <button
                        class="px-6 py-1.5 bg-white text-black font-bold rounded-full border border-gray-400 hover:bg-gray-100 transition">Minuman</button>
                </div>
            </div>


            <!-- CARD GRID MENU -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

                @forelse ($menus as $menu)
                    <div onclick="showDetail(this)" data-name="{{ $menu->nama_menu }}" data-price="{{ $menu->harga }}"
                        data-foto="{{ $menu->foto }}"
                        data-category="{{ $menu->kategori ?? ($menu->category ?? '-') }}"
                        data-status="{{ $menu->status }}" data-stok="{{ $menu->stok }}"
                        data-description="{{ $menu->deskripsi ?? 'Deskripsi belum tersedia.' }}"
                        class="bg-white rounded-2xl overflow-hidden
                   border border-emerald-300 shadow-sm
                   hover:shadow-lg hover:-translate-y-1
                   transition cursor-pointer relative">

                        <!-- BADGE NEW -->
                        <div
                            class="absolute top-3 right-3 bg-amber-500
                        text-white text-xs font-bold px-3 py-1
                        rounded-full shadow z-10">
                            New
                        </div>

                        <!-- FOTO -->
                        <div class="h-48 w-full overflow-hidden">
                            <img src="{{ $menu->foto ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=300&auto=format&fit=crop' }}"
                                alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                        </div>

                        <!-- KONTEN -->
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

                            <p class="text-xs text-amber-600 font-semibold pt-2">
                                Lihat detail menu →
                            </p>

                        </div>
                    </div>

                @empty

                    <div class="col-span-full bg-white rounded-2xl p-8 text-center">
                        <p class="text-gray-500">
                            Belum ada menu yang tersedia.
                        </p>
                    </div>
                @endforelse

            </div>

        </div>

        <!-- SECTION MAKANAN BARU -->
        <div class="space-y-4 pt-4">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                     Makanan Baru
                </h2>
                <a href="#" class="text-sm font-bold text-blue-500 hover:underline flex items-center gap-1">
                    Lihat Semua ➔
                </a>
            </div>

            <!-- Banner Highlight Makanan Baru Orange-Yellow -->
            <div
                class="bg-gradient-to-r from-amber-300 to-amber-200 rounded-2xl p-4 flex items-center space-x-4 shadow-sm border border-amber-300">
                <span class="bg-amber-500 text-white font-extrabold px-5 py-2 rounded-xl text-sm shadow">
                    New
                </span>
                <p class="text-sm font-bold text-amber-950">
                    Ada beberapa menu baru yang bisa kamu coba!
                </p>
            </div>
        </div>


        <!-- POPUP DETAIL MENU -->
        <div id="detailModal"
            class="fixed inset-0 z-[100] hidden items-center justify-center
           bg-black/40 backdrop-blur-sm px-4 py-6">

            <div class="bg-white w-full max-w-lg max-h-[90vh]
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
                            <p class="text-sm text-gray-400 mb-1">Kategori</p>
                            <p id="detailKategori" class="font-semibold text-gray-800"></p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-400 mb-1">Stok</p>
                            <p id="detailStok" class="font-semibold text-gray-800"></p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-400 mb-1">Status</p>
                            <p id="detailKetersediaan" class="font-semibold text-gray-800"></p>
                        </div>

                    </div>

                    <div class="bg-amber-50 rounded-2xl p-5 mt-6">

                        <h3 class="font-bold text-gray-800 mb-2">
                            Tentang Menu
                        </h3>

                        <p id="detailDeskripsi" class="text-sm text-gray-600 leading-relaxed">
                        </p>

                    </div>

                    <button onclick="closeDetail()"
                        class="w-full mt-6 bg-amber-500 hover:bg-amber-600
                       text-white font-bold py-3 rounded-xl transition">
                        Tutup
                    </button>

                </div>
            </div>
        </div>


        <!-- JAVASCRIPT DETAIL -->
        <script>
            function showDetail(element) {

                const nama = element.dataset.name;
                const harga = element.dataset.price;
                const foto = element.dataset.foto;
                const kategori = element.dataset.category;
                const status = element.dataset.status;
                const deskripsi = element.dataset.description;
                const stok = element.dataset.stok;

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

                gambar.src = foto || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600';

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

            document.getElementById('detailModal').addEventListener('click', function(e) {

                if (e.target === this) {
                    closeDetail();
                }

            });
        </script>


    </div>

</body>

</html>
