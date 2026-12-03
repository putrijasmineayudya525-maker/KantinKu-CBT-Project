@extends('layouts.app')

@section('title', 'Kelola Stok | KantinKu')

@section('content')

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
      @include('layouts.sidebar')


        <!-- MAIN CONTENT -->
        <main class="flex-1 p-8">

            <!-- NOTIFIKASI BERHASIL -->
            @if (session('success'))
                <div
                    class="mb-6 bg-green-100 border border-green-200
                            text-green-600 px-4 py-3 rounded-xl">

                    {{ session('success') }}

                </div>
            @endif


            <!-- HEADER -->
            <div class="mb-8">

                <h2 class="text-3xl font-bold text-gray-800">
                    Kelola Stok Menu
                </h2>

                <p class="text-gray-500 mt-2">
                    Pantau dan atur stok bahan dan menu yg tersedia di kantin.
                </p>

            </div>


            <!-- SEARCH + FILTER + BUTTON -->
            <div class="flex flex-col lg:flex-row
            lg:items-end lg:justify-between
            gap-5 mb-6">

                <!-- FILTER KATEGORI -->
                <div>

                    <label class="block text-sm font-semibold text-gray-600 mb-2">
                        Filter Kategori
                    </label>

                    <form action="{{ route('admin.stok') }}" method="GET">

                        <!-- Simpan search -->
                        @if (request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif

                        <select name="kategori" onchange="this.form.submit()"
                            class="w-64
                       border border-blue-200
                       rounded-xl
                       px-6 py-3
                       bg-white
                       text-gray-600
                       focus:outline-none
                       focus:ring-2 focus:ring-amber-300">

                            <option value="" {{ !request('kategori') ? 'selected' : '' }}>
                                Semua
                            </option>

                            <option value="Makanan" {{ request('kategori') == 'Makanan' ? 'selected' : '' }}>
                                Makanan
                            </option>

                            <option value="Minuman" {{ request('kategori') == 'Minuman' ? 'selected' : '' }}>
                                Minuman
                            </option>

                        </select>

                    </form>

                </div>


                <!-- CARI MENU + TAMBAH STOK -->
                <div class="flex flex-col sm:flex-row gap-3">

                    <!-- CARI MENU -->
                    <form action="{{ route('admin.stok') }}" method="GET" class="relative">

                        <!-- Simpan kategori -->
                        @if (request('kategori'))
                            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                        @endif

                        <span class="absolute left-4 top-3 text-gray-500 text-lg">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-4-4" />
                            </svg>
                        </span>

                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari menu..."
                            class="w-full sm:w-64
                       border border-blue-200
                       rounded-xl
                       pl-11 pr-4 py-3
                       bg-white
                       focus:outline-none
                       focus:ring-2 focus:ring-amber-300">

                    </form>


                    <!-- TAMBAH STOK -->
                    <button type="button" onclick="openModal()"
                        class="bg-amber-400 hover:bg-amber-500
                   text-gray-800 font-semibold
                   px-6 py-3 rounded-xl shadow-sm">

                        ＋ Tambah Stok

                    </button>

                </div>

            </div>


            <!-- TABEL -->
            <div class="bg-white border border-blue-200 rounded-xl overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full">

                        <!-- HEADER -->
                        <thead>

                            <tr class="border-b border-gray-300">

                                <th class="text-left px-6 py-4 text-sm font-bold text-gray-800">
                                    Nama Menu
                                </th>

                                <th class="text-left px-6 py-4 text-sm font-bold text-gray-800">
                                    Kategori
                                </th>

                                <th class="text-left px-6 py-4 text-sm font-bold text-gray-800">
                                    Stok Tersedia
                                </th>

                                <th class="text-left px-6 py-4 text-sm font-bold text-gray-800">
                                    Status
                                </th>

                                <th class="text-center px-6 py-4 text-sm font-bold text-gray-800">
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <!-- DATA -->
                        <tbody>

                            @forelse ($menus as $menu)
                                <tr class="border-b border-gray-300 hover:bg-gray-50">

                                    <!-- NAMA MENU -->
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $menu->nama_menu }}
                                    </td>


                                    <!-- KATEGORI -->
                                    <td class="px-6 py-4">

                                        @if ($menu->kategori == 'Makanan')
                                            <span
                                                class="inline-block bg-amber-100 text-amber-600
                                                         text-xs px-3 py-1 rounded-lg">
                                                Makanan
                                            </span>
                                        @else
                                            <span
                                                class="inline-block bg-cyan-100 text-cyan-500
                                                         text-xs px-3 py-1 rounded-lg">
                                                Minuman
                                            </span>
                                        @endif

                                    </td>


                                    <!-- STOK -->
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $menu->stok }} Porsi
                                    </td>


                                    <!-- STATUS -->
                                    <td class="px-6 py-4">

                                        @if ($menu->stok > 0)
                                            <span
                                                class="inline-block bg-green-100 text-green-500
                                                         text-xs px-3 py-1 rounded-lg">
                                                Tersedia
                                            </span>
                                        @else
                                            <span
                                                class="inline-block bg-red-100 text-red-500
                                                         text-xs px-3 py-1 rounded-lg">
                                                Habis
                                            </span>
                                        @endif

                                    </td>


                                    <!-- AKSI -->
                                    <td class="px-6 py-4 text-center">

                                        <a href="{{ route('admin.stok.edit', $menu->id) }}"
                                            class="text-gray-600 hover:text-amber-500" title="Edit stok">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z" />
                                            </svg>
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">

                                        Belum ada data stok menu.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>


                <!-- FOOTER -->
                <div
                    class="px-6 py-4 flex flex-col sm:flex-row
                            justify-between items-center gap-3
                            text-sm text-gray-500">

                    <p>
                        Menampilkan {{ $menus->count() }} dari {{ $menus->total() }} menu
                    </p>

                    <div>
                        {{ $menus->links() }}
                    </div>

                </div>

            </div>

        </main>

    </div>

    <div id="stokModal" class="hidden fixed inset-0 bg-black/40
               items-center justify-center z-50">

        <div class="bg-white rounded-2xl shadow-xl
                    w-full max-w-md mx-4 p-6">


            <!-- MODAL HEADER -->
            <div class="flex justify-between items-start mb-6">

                <div>

                    <h3 class="text-xl font-bold text-gray-800">
                        Tambah Stok
                    </h3>

                    <p class="text-sm text-gray-400 mt-1">
                        Tambahkan stok untuk menu yang dipilih.
                    </p>

                </div>

                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-xl">

                    ✕

                </button>

            </div>


            <!-- ERROR VALIDASI -->
            @if ($errors->any())

                <div
                    class="mb-4 bg-red-50 border border-red-200
                            text-red-500 rounded-xl p-3 text-sm">

                    <ul class="list-disc list-inside">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif


            <!-- FORM -->
            <form action="{{ route('admin.stok.tambah') }}" method="POST">

                @csrf


                <!-- PILIH MENU -->
                <div class="mb-4">

                    <label class="block text-sm font-semibold text-gray-600 mb-2">
                        Nama Menu
                    </label>

                    <select name="menu_id" required
                        class="w-full border border-gray-200
                               rounded-xl px-4 py-3
                               bg-white
                               focus:outline-none
                               focus:ring-2 focus:ring-amber-300">

                        <option value="">
                            Pilih menu
                        </option>

                        @foreach ($menus as $menu)
                            <option value="{{ $menu->id }}">

                                {{ $menu->nama_menu }}
                                - Stok {{ $menu->stok }}

                            </option>
                        @endforeach

                    </select>

                </div>


                <!-- JUMLAH STOK -->
                <div class="mb-6">

                    <label class="block text-sm font-semibold text-gray-600 mb-2">
                        Jumlah Stok
                    </label>

                    <input type="number" name="jumlah_stok" min="1" required
                        placeholder="Masukkan jumlah stok"
                        class="w-full border border-gray-200
                               rounded-xl px-4 py-3
                               focus:outline-none
                               focus:ring-2 focus:ring-amber-300">

                </div>


                <!-- BUTTON -->
                <div class="flex justify-end gap-3">

                    <button type="button" onclick="closeModal()"
                        class="px-5 py-2.5 rounded-xl
                               text-gray-600
                               hover:bg-gray-100">

                        Batal

                    </button>

                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl
                               bg-amber-400 hover:bg-amber-500
                               text-gray-800 font-semibold">

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>


    <!-- JAVASCRIPT MODAL -->
    <script>
        function openModal() {

            const modal = document.getElementById('stokModal');

            modal.classList.remove('hidden');

            modal.classList.add('flex');

        }


        function closeModal() {

            const modal = document.getElementById('stokModal');

            modal.classList.add('hidden');

            modal.classList.remove('flex');

        }
    </script>

@endsection