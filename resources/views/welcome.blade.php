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

    <!-- NAVBAR -->
<nav class="bg-white shadow-sm py-4 px-8 flex justify-between items-center sticky top-0 z-50">
    <div class="flex items-center space-x-2">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-amber-500">🍴 KantinKu</a>
    </div>
    
    <div class="hidden md:flex space-x-6 text-sm font-medium text-gray-600">
        <a href="{{ route('home') }}" class="text-amber-500 font-semibold border-b-2 border-amber-500 pb-1">Home</a>
        <a href="#" class="hover:text-amber-500 transition">Menu Kantin</a>
        <a href="#" class="hover:text-amber-500 transition">Tentang</a>
    </div>

    <div class="flex items-center space-x-3">
        @guest
            <!-- Jika BELUM Login: Tampilkan Tombol Masuk/Login & Register -->
            <a href="{{ route('login') }}" class="px-5 py-2 text-sm font-semibold text-amber-500 border border-amber-500 rounded-full hover:bg-amber-50 transition">Masuk</a>
            <a href="{{ route('register') }}" class="px-5 py-2 text-sm font-semibold text-white bg-amber-500 rounded-full hover:bg-amber-600 shadow transition">Daftar</a>
        @endguest

        @auth
            <!-- Jika SUDAH Login: Masuk/Daftar HILANG, diganti Nama & Logout -->
            <span class="text-sm font-bold text-gray-700">Halo, {{ Auth::user()->name }} 👋</span>
            
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-red-500 rounded-full hover:bg-red-600 shadow transition">
                    Logout
                </button>
            </form>
        @endauth
    </div>
</nav>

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
                    <span>📅 {{ date('l, d F Y') }}</span>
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
                    🍴 Menu Hari Ini
                </h2>
                <!-- Filter Buttons Sesuai Figma -->
                <div class="flex items-center space-x-2">
                    <button
                        class="px-6 py-1.5 bg-amber-400 text-black font-bold rounded-full border-2 border-amber-500 shadow-sm">Semua</button>
                    <button
                        class="px-6 py-1.5 bg-white text-black font-bold rounded-full border border-gray-400 hover:bg-gray-100 transition">Makanan</button>
                    <button
                        class="px-6 py-1.5 bg-white text-black font-bold rounded-full border border-gray-400 hover:bg-gray-100 transition">Minuman</button>
                </div>
            </div>

            <!-- CARD GRID MENU (DATA DINAMIS) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

                @forelse ($menus as $menu)
                    <div
                        class="bg-white rounded-2xl overflow-hidden border border-emerald-400 shadow-sm hover:shadow-md transition relative">

                        <!-- Badge "New" di pojok kanan atas gambar -->
                        <div
                            class="absolute top-3 right-3 bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow z-10">
                            New
                        </div>

                        <!-- Gambar Menu -->
                        <div class="h-40 w-full overflow-hidden">
                            <img src="{{ $menu->foto ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=300&auto=format&fit=crop' }}"
                                alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                        </div>

                        <!-- Konten Kartu -->
                        <div class="p-4 space-y-1">
                            <h3 class="font-bold text-gray-900 text-base">{{ $menu->nama_menu }}</h3>
                            <p class="text-xs font-semibold text-amber-500">Rp
                                {{ number_format($menu->harga, 0, ',', '.') }}</p>

                            <div class="pt-2">
                                <span
                                    class="text-[10px] px-3 py-1 {{ $menu->status == 'Tersedia' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-600' }} font-bold rounded-full inline-block">
                                    {{ $menu->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Jika Belum Ada Data di Database (Tampilan Contoh Statis Sesuai Figma) -->
                    <div class="bg-white rounded-2xl overflow-hidden border border-emerald-400 shadow-sm relative">
                        <div
                            class="absolute top-3 right-3 bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                            New</div>
                        <img src="https://i.pinimg.com/736x/a2/27/d4/a227d41c792cb9933e373a9591a4b83f.jpg"
                            class="w-full h-40 object-cover">
                        <div class="p-4 space-y-1">
                            <h3 class="font-bold text-gray-900">Es Cream</h3>
                            <p class="text-xs font-semibold text-amber-500">Rp 5.000</p>
                            <span
                                class="text-[10px] px-3 py-1 bg-emerald-100 text-emerald-700 font-bold rounded-full inline-block">Tersedia</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl overflow-hidden border border-emerald-400 shadow-sm relative">
                        <div
                            class="absolute top-3 right-3 bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                            New</div>
                        <img src="https://i.pinimg.com/736x/7f/89/d1/7f89d1023ee729cbf598a2c1788ec4a5.jpg"
                            class="w-full h-40 object-cover">
                        <div class="p-4 space-y-1">
                            <h3 class="font-bold text-gray-900">Roti O</h3>
                            <p class="text-xs font-semibold text-amber-500">Rp 5.000</p>
                            <span
                                class="text-[10px] px-3 py-1 bg-emerald-100 text-emerald-700 font-bold rounded-full inline-block">Tersedia</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl overflow-hidden border border-emerald-400 shadow-sm relative">
                        <img src="https://i.pinimg.com/736x/2d/30/e7/2d30e777713a374f92042d08397d17b7.jpg"
                            class="w-full h-40 object-cover">
                        <div class="p-4 space-y-1">
                            <h3 class="font-bold text-gray-900">Mie Ayam</h3>
                            <p class="text-xs font-semibold text-amber-500">Rp 12.000</p>
                            <span
                                class="text-[10px] px-3 py-1 bg-gray-200 text-gray-600 font-bold rounded-full inline-block">Habis</span>
                        </div>
                    </div>
                @endforelse

            </div>
        </div>

        <!-- SECTION MAKANAN BARU -->
        <div class="space-y-4 pt-4">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    ⭐ Makanan Baru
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

    </div>

</body>

</html>
