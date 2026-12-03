@extends('layouts.app')

@section('title', 'Petugas P5 | KantinKu')

@section('content')
    <div class="flex min-h-screen bg-gray-50">
        @include('layouts.sidebar')

        <main class="min-w-0 flex-1 p-6 sm:p-8">
            <div class="mx-auto max-w-6xl">
                <p class="text-sm font-medium text-gray-500">Pengelolaan P5</p>
                <div class="mt-1 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Data Petugas P5</h1>
                        <p class="mt-2 text-gray-600">Kelola data petugas P5 Kantin Utama.</p>
                    </div>
                    <a href="{{ route('admin.petugas-p5.create') }}"
                        class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#4D8B31] px-5 py-3 font-semibold text-white transition hover:bg-green-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                        Tambah Petugas
                    </a>
                </div>

                @if (session('success'))
                    <p class="mt-5 rounded-xl bg-green-50 p-4 text-sm font-medium text-green-800" role="status">
                        {{ session('success') }}
                    </p>
                @endif

                <section class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
                    aria-label="Daftar petugas P5">
                    @if ($petugas->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[42rem] text-left text-sm">
                                <thead class="bg-gray-50 text-gray-600">
                                    <tr>
                                        <th scope="col" class="px-5 py-4 font-semibold">Nama</th>
                                        <th scope="col" class="px-5 py-4 font-semibold">NIS</th>
                                        <th scope="col" class="px-5 py-4 font-semibold">Rayon</th>
                                        <th scope="col" class="px-5 py-4 font-semibold">Rombel</th>
                                        <th scope="col" class="px-5 py-4 text-right font-semibold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($petugas as $petugasP5)
                                        <tr>
                                            <th scope="row" class="px-5 py-4 font-medium text-gray-900">
                                                {{ $petugasP5->nama }}
                                            </th>
                                            <td class="px-5 py-4 text-gray-600">{{ $petugasP5->nis }}</td>
                                            <td class="px-5 py-4 text-gray-600">{{ $petugasP5->rayon }}</td>
                                            <td class="px-5 py-4 text-gray-600">{{ $petugasP5->rombel }}</td>
                                            <td class="px-5 py-4">
                                                <div class="flex justify-end gap-3">
                                                    <a href="{{ route('admin.petugas-p5.edit', $petugasP5) }}"
                                                        class="font-semibold text-[#4D8B31] hover:underline">
                                                        Edit
                                                    </a>
                                                    <form action="{{ route('admin.petugas-p5.destroy', $petugasP5) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Hapus data petugas ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="font-semibold text-red-600 hover:underline">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="border-t border-gray-100 px-5 py-3">
                            {{ $petugas->links() }}
                        </div>
                    @else
                        <p class="p-8 text-center text-gray-600">Belum ada data petugas P5.</p>
                    @endif
                </section>
            </div>
        </main>
    </div>
@endsection
