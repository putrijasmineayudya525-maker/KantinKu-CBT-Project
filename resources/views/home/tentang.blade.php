@extends('layouts.app')

@section('title', 'KantinKu - Tentang')

@section('content')

    @include('layouts.navbar')

    <!-- HALAMAN TENTANG -->
    <div class="max-w-6xl mx-auto px-4 py-10">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100
                    px-8 py-10 md:px-12">

            <!-- JUDUL -->
            <div class="mb-8">
                <h1 class="text-4xl font-extrabold text-gray-900 md:text-5xl">
                    Tentang KantinKu
                </h1>
            </div>


            <!-- ISI -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">

                <!-- TEKS -->
                <div>

                    <p class="text-lg text-gray-600 font-semibold leading-relaxed">
                        KantinKu adalah website sederhana yang dibuat
                        untuk memudahkan siswa dalam melihat menu
                        kantin sekolah setiap harinya. Di sini kamu bisa
                        mengecek menu makanan, minuman, dan snack
                        yang tersedia, termasuk menu baru yang
                        sedang ditawarkan.
                    </p>

                </div>


                <!-- GAMBAR -->
                <div class="flex justify-center">

                    <img
                        src="https://i.pinimg.com/736x/8b/12/88/8b1288f176d2ce63dacab6f2522ae981.jpg"
                        class="w-64 md:w-80 object-contain">

                </div>

            </div>


            <!-- PESAN -->
            <div class="mt-10">

                <div class="bg-amber-300 rounded-xl
                            py-3 px-6 text-center">

                    <p class="text-2xl font-extrabold text-gray-600">
                        Makan enak, Semangat belajar!
                    </p>

                </div>

            </div>

        </div>

    </div>

    <x-footer />

@endsection