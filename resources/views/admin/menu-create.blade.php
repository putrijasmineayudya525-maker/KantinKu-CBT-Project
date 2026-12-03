@extends('layouts.app')

@section('title', 'Tambah Menu | KantinKu')

@section('content')

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        @include('layouts.sidebar')


        <!-- MAIN -->
        <main class="flex-1 p-8">

            <div class="max-w-2xl mx-auto">

                <div class="bg-white rounded-2xl shadow-sm p-8">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Tambah Menu
                    </h2>

                    <p class="text-gray-400 mt-1 mb-6">
                        Tambahkan menu baru ke kantin.
                    </p>


                    <!-- ERROR -->
                    @if ($errors->any())

                        <div
                            class="bg-red-50 border border-red-200
                                    text-red-500 rounded-xl
                                    p-4 mb-5 text-sm">

                            <ul class="list-disc list-inside">

                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach

                            </ul>

                        </div>

                    @endif


                    <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">

                        @csrf


                        <!-- NAMA MENU -->
                        <div class="mb-5">

                            <label
                                class="block text-sm font-semibold
                                          text-gray-600 mb-2">

                                Nama Menu

                            </label>

                            <input type="text" name="nama_menu" value="{{ old('nama_menu') }}"
                                placeholder="Contoh: Es Cream" required
                                class="w-full border border-gray-200
                                       rounded-xl px-4 py-3
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-amber-300">

                        </div>


                        <!-- KATEGORI -->
                        <div class="mb-5">

                            <label
                                class="block text-sm font-semibold
                                          text-gray-600 mb-2">

                                Kategori

                            </label>

                            <select name="kategori" required
                                class="w-full border border-gray-200
                                       rounded-xl px-4 py-3
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-amber-300">

                                <option value="">
                                    Pilih kategori
                                </option>

                                <option value="Makanan">
                                    Makanan
                                </option>

                                <option value="Minuman">
                                    Minuman
                                </option>

                            </select>

                        </div>


                        <!-- HARGA -->
                        <div class="mb-5">

                            <label
                                class="block text-sm font-semibold
                                          text-gray-600 mb-2">

                                Harga

                            </label>

                            <input type="number" name="harga" min="0" value="{{ old('harga') }}"
                                placeholder="Contoh: 5000" required
                                class="w-full border border-gray-200
                                       rounded-xl px-4 py-3
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-amber-300">

                        </div>

                        <!-- DESKRIPSI -->
                        <div class="mb-5">

                            <label class="block text-sm font-semibold
                  text-gray-600 mb-2">

                                Deskripsi

                            </label>

                            <textarea name="deskripsi" rows="4" placeholder="Contoh: Es cream lembut dengan rasa cokelat yang segar."
                                class="w-full border border-gray-200
               rounded-xl px-4 py-3
               focus:outline-none
               focus:ring-2
               focus:ring-amber-300">{{ old('deskripsi') }}</textarea>

                        </div>

                        <!-- MENU BARU -->
                        <div class="mb-5">
                            <label class="block text-sm font-semibold text-gray-600 mb-2">
                                Menu Baru?
                            </label>

                            <select name="is_new"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3
               focus:outline-none focus:ring-2 focus:ring-amber-300">

                                <option value="0" {{ old('is_new', '0') == '0' ? 'selected' : '' }}>
                                    Bukan Menu Baru
                                </option>

                                <option value="1" {{ old('is_new') == '1' ? 'selected' : '' }}>
                                    Ya, Menu Baru
                                </option>

                            </select>
                        </div>

                        <!-- FOTO MENU -->
                        <div class="mb-5">

                            <label class="block text-sm font-semibold text-gray-600 mb-2">
                                Foto Menu
                            </label>

                            <input type="file" name="foto" accept="image/*"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3
               focus:outline-none focus:ring-2 focus:ring-amber-300">

                            <p class="text-xs text-gray-400 mt-2">
                                Format foto JPG, JPEG, PNG, atau WEBP.
                            </p>

                        </div>


                        <!-- STOK -->
                        <div class="mb-5">

                            <label
                                class="block text-sm font-semibold
                                          text-gray-600 mb-2">

                                Stok

                            </label>

                            <input type="number" name="stok" min="0" value="{{ old('stok') }}"
                                placeholder="Contoh: 10" required
                                class="w-full border border-gray-200
                                       rounded-xl px-4 py-3
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-amber-300">

                        </div>


                        <!-- STATUS -->
                        <div class="mb-6">

                            <label
                                class="block text-sm font-semibold
                                          text-gray-600 mb-2">

                                Status

                            </label>

                            <select name="status" required
                                class="w-full border border-gray-200
                                       rounded-xl px-4 py-3
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-amber-300">

                                <option value="Tersedia">
                                    Tersedia
                                </option>

                                <option value="Habis">
                                    Habis
                                </option>

                            </select>

                        </div>


                        <!-- BUTTON -->
                        <div class="flex justify-end gap-3">

                            <a href="{{ route('admin.menu') }}"
                                class="px-5 py-3 rounded-xl
                                       text-gray-600
                                       hover:bg-gray-100">

                                Batal

                            </a>


                            <button type="submit"
                                class="bg-amber-400
                                       hover:bg-amber-500
                                       text-gray-800
                                       font-semibold
                                       px-6 py-3
                                       rounded-xl">

                                Simpan Menu

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </main>

    </div>

@endsection
