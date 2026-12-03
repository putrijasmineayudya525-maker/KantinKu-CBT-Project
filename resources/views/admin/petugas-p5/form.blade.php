@extends('layouts.app')

@section('title', $title . ' | KantinKu')

@section('content')
    <div class="flex min-h-screen bg-gray-50">
        @include('layouts.sidebar')

        <main class="min-w-0 flex-1 p-6 sm:p-8">
            <div class="mx-auto max-w-3xl">
                <a href="{{ route('admin.petugas-p5.index') }}"
                    class="text-sm font-semibold text-[#4D8B31] hover:underline">
                    Kembali ke Data Petugas P5
                </a>
                <h1 class="mt-3 text-3xl font-bold text-gray-900">{{ $title }}</h1>
                <p class="mt-2 text-gray-600">Isi identitas petugas P5 Kantin Utama.</p>

                <form action="{{ $action }}" method="POST"
                    class="mt-6 space-y-5 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    @csrf
                    @if ($method === 'PUT')
                        @method('PUT')
                    @endif

                    <div>
                        <label for="nama" class="mb-1 block text-sm font-semibold text-gray-700">Nama lengkap</label>
                        <input id="nama" name="nama" value="{{ old('nama', $petugasP5->nama) }}" required
                            maxlength="255" autocomplete="name"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                        @error('nama')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nis" class="mb-1 block text-sm font-semibold text-gray-700">NIS</label>
                        <input id="nis" name="nis" value="{{ old('nis', $petugasP5->nis) }}" required
                            maxlength="30" inputmode="numeric"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                        @error('nis')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="rayon" class="mb-1 block text-sm font-semibold text-gray-700">Rayon</label>
                            <input id="rayon" name="rayon" value="{{ old('rayon', $petugasP5->rayon) }}" required
                                maxlength="100"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                            @error('rayon')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="rombel" class="mb-1 block text-sm font-semibold text-gray-700">Rombel</label>
                            <input id="rombel" name="rombel" value="{{ old('rombel', $petugasP5->rombel) }}" required
                                maxlength="100"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                            @error('rombel')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <button type="submit"
                        class="rounded-xl bg-[#4D8B31] px-5 py-3 font-semibold text-white transition hover:bg-green-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                        {{ $method === 'PUT' ? 'Simpan Perubahan' : 'Simpan Petugas' }}
                    </button>
                </form>
            </div>
        </main>
    </div>
@endsection
