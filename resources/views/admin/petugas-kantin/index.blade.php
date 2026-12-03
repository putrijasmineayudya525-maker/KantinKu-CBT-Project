@extends('layouts.app')

@section('title', 'Akses Petugas Kantin | KantinKu')

@section('content')
    <div class="flex min-h-screen bg-gray-50">
        @include('layouts.sidebar')

        <main class="min-w-0 flex-1 p-6 sm:p-8">
            <div class="mx-auto max-w-6xl">
                <p class="text-sm font-medium text-gray-500">Pengaturan Akses</p>
                <div class="mt-1 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Akses Petugas Kantin</h1>
                        <p class="mt-2 text-gray-600">
                            Petugas hanya bisa mengelola stok. Akses berakhir tengah malam.
                        </p>
                    </div>
                    @if ($activeCount < 2)
                        <a href="{{ route('admin.petugas-kantin.create') }}"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#4D8B31] px-5 py-3 font-semibold text-white transition hover:bg-green-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                            Tambah Akun Petugas
                        </a>
                    @else
                        <p class="rounded-xl bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-900" role="status">
                            Batas 2 akun aktif sudah tercapai.
                        </p>
                    @endif
                </div>

                @if (session('success'))
                    <p class="mt-5 rounded-xl bg-green-50 p-4 text-sm font-medium text-green-800" role="status">
                        {{ session('success') }}
                    </p>
                @endif
                @if (session('warning'))
                    <p class="mt-5 rounded-xl bg-amber-50 p-4 text-sm font-medium text-amber-900" role="status">
                        {{ session('warning') }}
                    </p>
                @endif

                <section class="mt-6 rounded-2xl border border-green-100 bg-green-50 p-5"
                    aria-label="Jumlah akun petugas aktif">
                    <p class="text-sm font-medium text-green-900">Akun petugas yang masih bisa mengakses stok</p>
                    <p class="mt-1 text-2xl font-bold text-[#4D8B31]">{{ $activeCount }} dari 2</p>
                </section>

                <section class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
                    aria-label="Daftar akun petugas">
                    @if ($accesses->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[48rem] text-left text-sm">
                                <thead class="bg-gray-50 text-gray-600">
                                    <tr>
                                        <th scope="col" class="px-5 py-4 font-semibold">Nama</th>
                                        <th scope="col" class="px-5 py-4 font-semibold">Email</th>
                                        <th scope="col" class="px-5 py-4 font-semibold">Akses berakhir</th>
                                        <th scope="col" class="px-5 py-4 font-semibold">Status</th>
                                        <th scope="col" class="px-5 py-4 text-right font-semibold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($accesses as $access)
                                        @php($isActive = $access->expires_at->isAfter($now))
                                        <tr>
                                            <th scope="row" class="px-5 py-4 font-medium text-gray-900">
                                                {{ $access->user->name }}
                                            </th>
                                            <td class="px-5 py-4 text-gray-600">{{ $access->user->email }}</td>
                                            <td class="px-5 py-4 text-gray-600">
                                                {{ $access->expires_at->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                            </td>
                                            <td class="px-5 py-4">
                                                <span
                                                    class="rounded-full px-3 py-1 text-xs font-semibold {{ $isActive ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                                    {{ $isActive ? 'Aktif' : 'Berakhir' }}
                                                </span>
                                            </td>
                                            <td class="px-5 py-4 text-right">
                                                @if ($isActive)
                                                    <form action="{{ route('admin.petugas-kantin.destroy', $access) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Cabut akses admin petugas ini sekarang?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="font-semibold text-red-600 hover:underline">
                                                            Cabut akses
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-gray-400">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="border-t border-gray-100 px-5 py-3">
                            {{ $accesses->links() }}
                        </div>
                    @else
                        <p class="p-8 text-center text-gray-600">Belum ada akun petugas kantin.</p>
                    @endif
                </section>
            </div>
        </main>
    </div>
@endsection
