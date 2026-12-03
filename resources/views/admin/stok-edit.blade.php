@extends('layouts.app')

@section('title', 'Edit Stok | KantinKu')

@section('content')

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        @include('layouts.sidebar')


        <!-- MAIN -->
        <main class="flex-1 p-8">

            <div class="max-w-2xl mx-auto">

                <div class="bg-white rounded-2xl shadow-sm p-8">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Edit Stok
                    </h2>

                    <p class="text-gray-400 mt-1 mb-6">
                        Ubah jumlah stok menu yang tersedia.
                    </p>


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


                    <!-- INFO MENU -->
                    <div class="bg-gray-50 rounded-xl p-4 mb-6">

                        <p class="text-sm text-gray-400">
                            Nama Menu
                        </p>

                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $menu->nama_menu }}
                        </p>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $menu->kategori }}
                        </p>

                    </div>


                    <form action="{{ route('admin.stok.update', $menu->id) }}" method="POST">

                        @csrf
                        @method('PUT')


                        <!-- STOK -->
                        <div class="mb-6">

                            <label
                                class="block text-sm font-semibold
                                          text-gray-600 mb-2">

                                Stok Tersedia

                            </label>

                            <div class="relative">

                                <input type="number" name="stok" min="0" value="{{ old('stok', $menu->stok) }}"
                                    required
                                    class="w-full border border-gray-200
                                           rounded-xl px-4 py-3
                                           focus:outline-none
                                           focus:ring-2
                                           focus:ring-amber-300">

                            </div>

                            <p class="text-xs text-gray-400 mt-2">
                                Masukkan jumlah stok dalam porsi.
                            </p>

                        </div>


                        <!-- BUTTON -->
                        <div class="flex justify-end gap-3">

                            <a href="{{ route('admin.stok') }}"
                                class="px-5 py-3 rounded-xl
                                       text-gray-600 hover:bg-gray-100">

                                Batal

                            </a>

                            <button type="submit"
                                class="bg-amber-400
                                       hover:bg-amber-500
                                       text-gray-800
                                       font-semibold
                                       px-6 py-3
                                       rounded-xl">

                                Simpan Perubahan

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </main>

    </div>

@endsection