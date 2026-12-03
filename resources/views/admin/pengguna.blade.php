@extends('layouts.app')

@section('title', 'Pengguna | KantinKu')

@section('content')

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        @include('layouts.sidebar')


        <!-- MAIN CONTENT -->
        <main class="flex-1 p-8">

            <!-- HEADER -->
            <div class="mb-8">

                <h1 class="text-3xl font-bold text-gray-800">
                    Pengguna Kantin
                </h1>

                <p class="text-gray-500 mt-2">
                    Lihat data pengguna Admin dan Siswa yang terdaftar.
                </p>

            </div>


            <!-- SEARCH -->
            <div class="bg-white rounded-2xl shadow-sm p-5 mb-8">

                <form action="{{ route('admin.pengguna') }}" method="GET">

                    <div class="relative">

                        <span class="absolute left-4 top-3 text-gray-500 text-lg">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-4-4" />
                            </svg>
                        </span>

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama, email, atau username..."
                            class="w-full border border-blue-200
                               rounded-xl
                               pl-11 pr-4 py-3
                               bg-white
                               focus:outline-none
                               focus:ring-2
                               focus:ring-amber-300">

                    </div>

                </form>

            </div>


            <!-- ========================= -->
            <!-- ADMIN -->
            <!-- ========================= -->

            <div class="mb-10">

                <div class="mb-4">

                    <h2 class="text-xl font-bold text-gray-800">
                        Admin
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Pengguna dengan email @admin.sch.id
                    </p>

                </div>


                <!-- TABLE ADMIN -->

                <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

                    <div class="overflow-x-auto">

                        <table class="w-full">

                            <thead>

                                <tr class="border-b border-blue-100">

                                    <th
                                        class="px-6 py-4 text-left
                                           text-sm font-semibold text-gray-600">
                                        Nama
                                    </th>

                                    <th
                                        class="px-6 py-4 text-left
                                           text-sm font-semibold text-gray-600">
                                        Email
                                    </th>

                                    <th
                                        class="px-6 py-4 text-left
                                           text-sm font-semibold text-gray-600">
                                        Username
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse ($admins as $user)
                                    <tr
                                        class="border-b border-gray-300
                                           hover:bg-gray-50">

                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $user->name }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $user->email }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $user->username ?? '-' }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="3"
                                            class="px-6 py-8 text-center
                                               text-gray-500">

                                            Tidak ada data Admin.

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            <!-- ========================= -->
            <!-- SISWA -->
            <!-- ========================= -->

            <div>

                <div class="mb-4">

                    <h2 class="text-xl font-bold text-gray-800">
                        Siswa
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Pengguna dengan email @smkwikrama.sch.id
                    </p>

                </div>


                <!-- TABLE SISWA -->

                <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

                    <div class="overflow-x-auto">

                        <table class="w-full">

                            <thead>

                                <tr class="border-b border-blue-100">

                                    <th
                                        class="px-6 py-4 text-left
                                           text-sm font-semibold text-gray-600">
                                        Nama
                                    </th>

                                    <th
                                        class="px-6 py-4 text-left
                                           text-sm font-semibold text-gray-600">
                                        Email
                                    </th>

                                    <th
                                        class="px-6 py-4 text-left
                                           text-sm font-semibold text-gray-600">
                                        Username
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse ($siswas as $user)
                                    <tr
                                        class="border-b border-gray-300
                                           hover:bg-gray-50">

                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $user->name }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $user->email }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $user->username ?? '-' }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="3"
                                            class="px-6 py-8 text-center
                                               text-gray-500">

                                            Tidak ada data Siswa.

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>
        </main>

    </div>

@endsection
