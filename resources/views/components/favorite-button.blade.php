@props(['menu', 'favoriteMenuIds' => []])

@php
    $isFavorite = in_array($menu->id, $favoriteMenuIds);
@endphp

@auth
    <form method="POST" action="{{ $isFavorite ? route('favorites.destroy', $menu) : route('favorites.store', $menu) }}"
        onclick="event.stopPropagation()">
        @csrf
        @if ($isFavorite)
            @method('DELETE')
        @endif
        <button type="submit" aria-label="{{ $isFavorite ? 'Hapus dari favorit' : 'Tambahkan ke favorit' }}"
            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
            class="inline-flex min-h-10 min-w-10 items-center justify-center rounded-full bg-white shadow-sm transition hover:scale-105 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4D8B31]">
            <svg class="h-5 w-5 {{ $isFavorite ? 'fill-red-500 text-red-500' : 'fill-none text-stone-600' }}"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path
                    d="M20.8 4.6a5.4 5.4 0 0 0-7.6 0L12 5.8l-1.2-1.2a5.4 5.4 0 0 0-7.6 7.6l1.2 1.2L12 21l7.6-7.6 1.2-1.2a5.4 5.4 0 0 0 0-7.6Z" />
            </svg>
        </button>
    </form>
@else
    <a href="{{ route('login') }}" aria-label="Masuk untuk menambahkan ke favorit"
        onclick="event.stopPropagation()"
        class="inline-flex min-h-10 min-w-10 items-center justify-center rounded-full bg-white text-gray-600 shadow-sm transition hover:scale-105 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4D8B31]">
        <svg class="h-5 w-5 fill-none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
            aria-hidden="true">
            <path
                d="M20.8 4.6a5.4 5.4 0 0 0-7.6 0L12 5.8l-1.2-1.2a5.4 5.4 0 0 0-7.6 7.6l1.2 1.2L12 21l7.6-7.6 1.2-1.2a5.4 5.4 0 0 0 0-7.6Z" />
        </svg>
    </a>
@endauth
