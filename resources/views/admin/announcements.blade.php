@extends('layouts.app')

@section('title', 'Informasi Kantin | KantinKu')

@section('content')
    <div class="flex min-h-screen bg-gray-50">
        @include('layouts.sidebar')

        <main class="min-w-0 flex-1 p-6 sm:p-8">
            <div class="mx-auto max-w-5xl">
                <p class="text-sm font-medium text-gray-500">Pengaturan Kantin</p>
                <h1 class="mt-1 text-3xl font-bold text-gray-900">Informasi Kantin</h1>
                <p class="mt-2 text-gray-600">Informasi aktif akan ditampilkan di halaman Home.</p>

                @if (session('success'))
                    <p class="mt-5 rounded-xl bg-green-50 p-4 text-sm font-medium text-green-800" role="status">
                        {{ session('success') }}
                    </p>
                @endif

                <form action="{{ route('admin.announcements.store') }}" method="POST"
                    class="mt-6 space-y-4 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    @csrf
                    <h2 class="text-xl font-bold text-gray-900">Tambah informasi</h2>
                    <div>
                        <label for="new-title" class="mb-1 block text-sm font-semibold text-gray-700">Judul</label>
                        <input id="new-title" name="title" value="{{ old('title') }}" required maxlength="160"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="new-body" class="mb-1 block text-sm font-semibold text-gray-700">Isi informasi</label>
                        <textarea id="new-body" name="body" rows="3" required maxlength="5000"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">{{ old('body') }}</textarea>
                        @error('body')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" checked
                            class="h-4 w-4 rounded border-gray-300 text-green-700 focus:ring-green-700">
                        Tampilkan di Home
                    </label>
                    <div>
                        <button type="submit"
                            class="rounded-xl bg-[#4D8B31] px-5 py-3 font-semibold text-white transition hover:bg-green-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                            Tambah Informasi
                        </button>
                    </div>
                </form>

                <section class="mt-8 space-y-4" aria-labelledby="announcements-heading">
                    <h2 id="announcements-heading" class="text-xl font-bold text-gray-900">Daftar informasi</h2>
                    @forelse ($announcements as $announcement)
                        <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                            <form action="{{ route('admin.announcements.update', $announcement) }}" method="POST"
                                class="space-y-4">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label for="title-{{ $announcement->id }}"
                                        class="mb-1 block text-sm font-semibold text-gray-700">Judul</label>
                                    <input id="title-{{ $announcement->id }}" name="title"
                                        value="{{ $announcement->title }}" required maxlength="160"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                                </div>
                                <div>
                                    <label for="body-{{ $announcement->id }}"
                                        class="mb-1 block text-sm font-semibold text-gray-700">Isi informasi</label>
                                    <textarea id="body-{{ $announcement->id }}" name="body" rows="3" required maxlength="5000"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">{{ $announcement->body }}</textarea>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-4">
                                    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                                        <input type="hidden" name="is_active" value="0">
                                        <input type="checkbox" name="is_active" value="1"
                                            @checked($announcement->is_active)
                                            class="h-4 w-4 rounded border-gray-300 text-green-700 focus:ring-green-700">
                                        Aktif dan tampil di Home
                                    </label>
                                    <div class="flex gap-2">
                                        <button type="submit"
                                            class="rounded-lg bg-[#4D8B31] px-4 py-2 font-semibold text-white hover:bg-green-800">
                                            Simpan
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <form action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST"
                                class="mt-3 border-t border-gray-100 pt-3">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-sm font-semibold text-red-600 hover:text-red-800"
                                    onclick="return confirm('Hapus informasi ini?')">
                                    Hapus informasi
                                </button>
                            </form>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center text-gray-600">
                            Belum ada informasi kantin.
                        </p>
                    @endforelse

                    {{ $announcements->links() }}
                </section>
            </div>
        </main>
    </div>
@endsection
