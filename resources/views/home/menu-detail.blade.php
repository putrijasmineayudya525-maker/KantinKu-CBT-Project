@extends('layouts.app')

@section('title', $menu->nama_menu . ' | KantinKu')

@section('content')
    @include('layouts.navbar')

    <main class="mx-auto max-w-5xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('menu.semua') }}"
            class="inline-flex min-h-11 items-center gap-2 font-semibold text-[#4D8B31] hover:underline">
            <span aria-hidden="true">←</span> Kembali ke menu
        </a>

        @if (session('success'))
            <p class="rounded-xl bg-green-50 p-4 text-sm font-medium text-green-800" role="status">
                {{ session('success') }}
            </p>
        @endif

        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
            @if ($menu->foto)
                <img src="{{ asset('storage/' . $menu->foto) }}" alt="Foto {{ $menu->nama_menu }}"
                    class="h-64 w-full object-cover sm:h-80">
            @endif
            <div class="p-6 sm:p-8">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-[#4D8B31]">{{ $menu->kategori }}</p>
                        <h1 class="mt-1 text-3xl font-bold text-gray-900">{{ $menu->nama_menu }}</h1>
                    </div>
                    <x-favorite-button :menu="$menu" :favorite-menu-ids="$favoriteMenuIds" />
                </div>
                <p class="mt-4 text-2xl font-bold text-gray-900">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                <p class="mt-3 leading-7 text-gray-600">{{ $menu->deskripsi ?: 'Deskripsi belum tersedia.' }}</p>
                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $menu->status === 'Tersedia' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                        {{ $menu->status }}
                    </span>
                    <span class="text-sm text-gray-600">
                        @if ($menu->reviews_count > 0)
                            <span class="inline-flex items-center gap-1">
                                <svg class="h-4 w-4 fill-amber-500 text-amber-500" viewBox="0 0 24 24"
                                    aria-hidden="true">
                                    <path
                                        d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" />
                                </svg>
                                {{ number_format((float) $menu->reviews_avg_rating, 1) }} dari 5 · {{ $menu->reviews_count }} ulasan
                            </span>
                        @else
                            Belum ada ulasan
                        @endif
                    </span>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.3fr)]">
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-gray-900">{{ $userReview ? 'Edit ulasanmu' : 'Beri rating dan ulasan' }}</h2>
                @auth
                    <form
                        action="{{ $userReview ? route('menu.reviews.update', $userReview) : route('menu.reviews.store', $menu) }}"
                        method="POST" class="mt-4 space-y-4">
                        @csrf
                        @if ($userReview)
                            @method('PUT')
                        @endif
                        <div>
                            <label for="rating" class="mb-1 block text-sm font-semibold text-gray-700">Rating</label>
                            <select id="rating" name="rating" required
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                                @foreach (range(5, 1) as $rating)
                                    <option value="{{ $rating }}" @selected(old('rating', $userReview?->rating ?? 5) == $rating)>
                                        {{ $rating }} bintang
                                    </option>
                                @endforeach
                            </select>
                            @error('rating')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="review-body" class="mb-1 block text-sm font-semibold text-gray-700">Ulasan</label>
                            <textarea id="review-body" name="body" rows="4" required maxlength="2000"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">{{ old('body', $userReview?->body) }}</textarea>
                            @error('body')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit"
                            class="rounded-xl bg-[#4D8B31] px-5 py-3 font-semibold text-white hover:bg-green-800">
                            {{ $userReview ? 'Simpan Perubahan' : 'Kirim Ulasan' }}
                        </button>
                    </form>
                    @if ($userReview)
                        <form action="{{ route('menu.reviews.destroy', $userReview) }}" method="POST" class="mt-3">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-semibold text-red-600 hover:underline">
                                Hapus ulasan saya
                            </button>
                        </form>
                    @endif
                @else
                    <p class="mt-3 text-sm leading-6 text-gray-600">Masuk untuk memberi rating dan ulasan pada menu ini.</p>
                    <a href="{{ route('login') }}"
                        class="mt-4 inline-flex rounded-xl bg-[#4D8B31] px-5 py-3 font-semibold text-white hover:bg-green-800">
                        Masuk
                    </a>
                @endauth
            </div>

            <div class="space-y-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Ulasan Pengunjung</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        Rata-rata {{ $menu->reviews_count > 0 ? number_format((float) $menu->reviews_avg_rating, 1) . ' dari 5' : 'belum tersedia' }}
                        · {{ $menu->reviews_count }} ulasan
                    </p>
                </div>

                @forelse ($reviews as $review)
                    <article class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $review->user->name }}</h3>
                                <p class="mt-1 flex gap-0.5 text-amber-500" aria-label="Rating {{ $review->rating }} dari 5">
                                    @foreach (range(1, 5) as $star)
                                        <svg class="h-4 w-4 {{ $star <= $review->rating ? 'fill-amber-500' : 'fill-none text-stone-300' }}"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                                            aria-hidden="true">
                                            <path
                                                d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" />
                                        </svg>
                                    @endforeach
                                </p>
                            </div>
                            <time class="text-xs text-gray-500" datetime="{{ $review->created_at->toIso8601String() }}">
                                {{ $review->created_at->format('d M Y') }}
                            </time>
                        </div>
                        <p class="mt-3 whitespace-pre-line text-sm leading-6 text-gray-700">{{ $review->body }}</p>
                    </article>
                @empty
                    <p class="rounded-2xl border border-dashed border-gray-300 bg-white p-6 text-sm text-gray-600">
                        Belum ada ulasan. Jadilah yang pertama memberi rating.
                    </p>
                @endforelse

                {{ $reviews->links() }}
            </div>
        </section>
    </main>
@endsection
