@extends('layouts.app')

@section('title', 'Kelola Menu | KantinKu')

@section('content')

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
       @include('layouts.sidebar')

        <!-- MAIN -->
        <main class="flex-1 p-8">


            <!-- SUCCESS -->
            @if (session('success'))
                <div
                    class="mb-6 bg-green-100 border border-green-200
                            text-green-600 px-4 py-3 rounded-xl">

                    {{ session('success') }}

                </div>
            @endif


            <!-- HEADER -->
            <div class="mb-6">

                <h2 class="text-3xl font-bold text-gray-800">
                    Kelola Menu Kantin
                </h2>

                <p class="text-gray-500 mt-2">
                    Atur dan kelola menu makanan, dan minuman
                    yang tersedia di kantin sekolah.
                </p>

            </div>


            <!-- SEARCH + TAMBAH -->
            <div
                class="flex flex-col lg:flex-row
                        lg:justify-between lg:items-end
                        gap-4 mb-5">


                <!-- SEARCH -->
                <form action="{{ route('admin.menu') }}" method="GET" class="relative">

                    <!-- Jika sedang filter kategori -->
                    @if (request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif


                    <span class="absolute left-4 top-3 text-gray-500">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                    </span>


                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Menu..."
                        class="w-full lg:w-64
                               border border-blue-200
                               rounded-xl
                               pl-11 pr-4 py-3
                               bg-white
                               focus:outline-none
                               focus:ring-2
                               focus:ring-amber-300">

                </form>


                <!-- TAMBAH MENU -->
                <a href="{{ route('admin.menu.create') }}"
                    class="bg-amber-400 hover:bg-amber-500
                           text-gray-800 font-semibold
                           px-6 py-3 rounded-xl
                           shadow-sm text-center">

                    ＋ Tambah Menu

                </a>

            </div>


            <!-- FILTER KATEGORI -->
            <div class="flex gap-3 mb-6">


                <!-- SEMUA -->
                <a href="{{ route('admin.menu') }}"
                    class="{{ !request('kategori') ? 'bg-amber-400 text-white' : 'bg-white text-gray-700' }}

                           border border-gray-300
                           font-semibold
                           px-6 py-2 rounded-xl">

                    Semua

                </a>


                <!-- MAKANAN -->
                <a href="{{ route('admin.menu', [
                    'kategori' => 'Makanan',
                    'search' => request('search'),
                ]) }}"
                    class="{{ request('kategori') == 'Makanan' ? 'bg-amber-400 text-white' : 'bg-white text-gray-700' }}

                           border border-gray-300
                           font-semibold
                           px-6 py-2 rounded-xl">

                    Makanan

                </a>


                <!-- MINUMAN -->
                <a href="{{ route('admin.menu', [
                    'kategori' => 'Minuman',
                    'search' => request('search'),
                ]) }}"
                    class="{{ request('kategori') == 'Minuman' ? 'bg-amber-400 text-white' : 'bg-white text-gray-700' }}

                           border border-gray-300
                           font-semibold
                           px-6 py-2 rounded-xl">

                    Minuman

                </a>

            </div>


            <!-- TABLE -->
            <div
                class="bg-white
                        border border-blue-200
                        rounded-xl
                        overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full">


                        <!-- HEADER -->
                        <thead>

                            <tr class="border-b border-gray-300">

                                <th class="text-left px-6 py-4 text-sm font-bold">
                                    Nama Menu
                                </th>

                                <th class="text-left px-6 py-4 text-sm font-bold">
                                    Kategori
                                </th>

                                <th class="text-left px-6 py-4 text-sm font-bold">
                                    Harga
                                </th>

                                <th class="text-left px-6 py-4 text-sm font-bold">
                                    Stok
                                </th>

                                <th class="text-left px-6 py-4 text-sm font-bold">
                                    Status
                                </th>

                                <th class="text-center px-6 py-4 text-sm font-bold">
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <!-- DATA -->
                        <tbody>

                            @forelse ($menus as $menu)
                                <tr
                                    class="border-b border-gray-300
                                           hover:bg-gray-50">


                                    <!-- NAMA -->
                                    <td class="px-6 py-4 text-sm text-gray-600">

                                        {{ $menu->nama_menu }}

                                    </td>


                                    <!-- KATEGORI -->
                                    <td class="px-6 py-4">

                                        @if ($menu->kategori == 'Makanan')
                                            <span
                                                class="bg-amber-100 text-amber-600
                                                         text-xs px-3 py-1 rounded-lg">

                                                Makanan

                                            </span>
                                        @else
                                            <span
                                                class="bg-cyan-100 text-cyan-500
                                                         text-xs px-3 py-1 rounded-lg">

                                                Minuman

                                            </span>
                                        @endif

                                    </td>


                                    <!-- HARGA -->
                                    <td class="px-6 py-4 text-sm text-gray-600">

                                        Rp {{ number_format($menu->harga, 0, ',', '.') }}

                                    </td>


                                    <!-- STOK -->
                                    <td class="px-6 py-4 text-sm text-gray-600">

                                        {{ $menu->stok }} Porsi

                                    </td>


                                    <!-- STATUS -->
                                    <td class="px-6 py-4">

                                        @if ($menu->status == 'Tersedia')
                                            <span
                                                class="bg-green-100 text-green-500
                                                         text-xs px-3 py-1 rounded-lg">

                                                Tersedia

                                            </span>
                                        @else
                                            <span
                                                class="bg-red-100 text-red-500
                                                         text-xs px-3 py-1 rounded-lg">

                                                Habis

                                            </span>
                                        @endif

                                    </td>


                                    <!-- AKSI -->
                                    <td class="px-6 py-4 text-center">


                                        <!-- EDIT -->
                                        <a href="{{ route('admin.menu.edit', $menu->id) }}"
                                            class="text-gray-600 hover:text-amber-500 mr-2" title="Edit menu">
                                            <svg class="inline h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z" />
                                            </svg>
                                        </a>


                                        <!-- HAPUS -->
                                        <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST"
                                            class="inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">

                                            @csrf

                                            @method('DELETE')

                                            <button type="submit" class="text-red-400 hover:text-red-600"
                                                title="Hapus menu">
                                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6" />
                                                    <path d="M10 11v5m4-5v5" />
                                                </svg>
                                            </button>

                                        </form>

                                    </td>

                                </tr>


                            @empty

                                <tr>

                                    <td colspan="6"
                                        class="px-6 py-12
                                               text-center
                                               text-gray-400">

                                        Belum ada menu.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>


                <!-- FOOTER -->
                <div
                    class="px-6 py-4
                            flex flex-col sm:flex-row
                            justify-between items-center
                            gap-3
                            text-sm text-gray-500">


                    <p>

                        Menampilkan {{ $menus->count() }}
                        dari {{ $menus->total() }} menu

                    </p>


                    <!-- PAGINATION -->
                    <div>

                        {{ $menus->withQueryString()->links() }}

                    </div>

                </div>

            </div>

        </main>

    </div>

@endsection
