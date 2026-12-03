@extends('layouts.app')

@section('title', 'Jam Operasional | KantinKu')

@section('content')
    <div class="flex min-h-screen bg-gray-50">
        @include('layouts.sidebar')

        <main class="min-w-0 flex-1 p-6 sm:p-8">
            <div class="mx-auto max-w-5xl">
                <p class="text-sm font-medium text-gray-500">Pengaturan Kantin</p>
                <h1 class="mt-1 text-3xl font-bold text-gray-900">Jam Operasional</h1>
                <p class="mt-2 text-gray-600">Atur jam buka kantin untuk setiap hari. Hari yang ditandai libur akan tampil sebagai tutup.</p>

                @if (session('success'))
                    <p class="mt-5 rounded-xl bg-green-50 p-4 text-sm font-medium text-green-800" role="status">
                        {{ session('success') }}
                    </p>
                @endif

                @if ($errors->any())
                    <div class="mt-5 rounded-xl bg-red-50 p-4 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Periksa kembali jadwal yang dimasukkan.</p>
                    </div>
                @endif

                <form action="{{ route('admin.operating-hours.update') }}" method="POST"
                    class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                    @csrf
                    @method('PUT')

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[42rem] text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="px-5 py-4 font-semibold">Hari</th>
                                    <th class="px-5 py-4 font-semibold">Status</th>
                                    <th class="px-5 py-4 font-semibold">Jam buka</th>
                                    <th class="px-5 py-4 font-semibold">Jam tutup</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($days as $day => $dayName)
                                    @php
                                        $schedule = $hours->get($day);
                                        $isClosed = old("hours.$day.is_closed", $schedule?->is_closed ?? true);
                                    @endphp
                                    <tr>
                                        <th scope="row" class="px-5 py-4 font-semibold text-gray-800">{{ $dayName }}</th>
                                        <td class="px-5 py-4">
                                            <select name="hours[{{ $day }}][is_closed]"
                                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                                                <option value="0" @selected(!$isClosed)>Buka</option>
                                                <option value="1" @selected($isClosed)>Libur / Tutup</option>
                                            </select>
                                        </td>
                                        <td class="px-5 py-4">
                                            <input type="time" name="hours[{{ $day }}][open_time]"
                                                value="{{ old("hours.$day.open_time", $schedule?->open_time ? substr($schedule->open_time, 0, 5) : '') }}"
                                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                                            @error("hours.$day.open_time")
                                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                            @enderror
                                        </td>
                                        <td class="px-5 py-4">
                                            <input type="time" name="hours[{{ $day }}][close_time]"
                                                value="{{ old("hours.$day.close_time", $schedule?->close_time ? substr($schedule->close_time, 0, 5) : '') }}"
                                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                                            @error("hours.$day.close_time")
                                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                            @enderror
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex justify-end border-t border-gray-100 p-5">
                        <button type="submit"
                            class="rounded-xl bg-[#4D8B31] px-5 py-3 font-semibold text-white transition hover:bg-green-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                            Simpan Jam Operasional
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
@endsection
