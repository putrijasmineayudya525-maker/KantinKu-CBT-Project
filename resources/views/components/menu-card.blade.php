@props(['menu', 'popular' => false, 'filterable' => false, 'favoriteMenuIds' => []])

<article
    @if ($filterable)
        data-menu-card
        data-category="{{ $menu->kategori }}"
        data-search-text="{{ $menu->nama_menu }} {{ $menu->deskripsi }}"
    @endif
    class="group flex h-full flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition-shadow duration-200 hover:border-amber-300 hover:shadow-md motion-reduce:transition-none">
    <div class="relative aspect-[4/3] overflow-hidden bg-[#f0ede6]">
        @if ($menu->foto)
            <img src="{{ asset('storage/' . $menu->foto) }}" alt="Foto {{ $menu->nama_menu }}"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02] motion-reduce:transform-none motion-reduce:transition-none"
                loading="lazy" decoding="async">
        @else
            <div class="flex h-full items-center justify-center text-amber-800/80" aria-hidden="true">
                <svg class="h-14 w-14" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6">
                    <circle cx="32" cy="32" r="21"></circle>
                    <circle cx="32" cy="32" r="14"></circle>
                    <path d="M10 10v17m-4-17v8m8-8v8m-4 0v15m38-23v23m0-23c-6 6-6 12 0 15"
                        stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
        @endif

        @if ($menu->is_new || $popular)
            <div class="absolute left-3 top-3 flex flex-wrap gap-2">
                @if ($menu->is_new)
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-950 shadow-sm">
                        Baru
                    </span>
                @endif
                @if ($popular)
                    <span class="rounded-full bg-stone-900 px-3 py-1 text-xs font-semibold text-white shadow-sm">
                        Terlaris
                    </span>
                @endif
            </div>
        @endif
        <div class="absolute right-3 top-3 z-10">
            <x-favorite-button :menu="$menu" :favorite-menu-ids="$favoriteMenuIds" />
        </div>
    </div>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-start justify-between gap-3">
            <h3 class="text-base font-semibold leading-6 text-stone-900 sm:text-lg">{{ $menu->nama_menu }}</h3>
            <span
                class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ $menu->status === 'Tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-100 text-stone-700' }}">
                {{ $menu->status }}
            </span>
        </div>

        @if ($menu->deskripsi)
            <p class="mt-2 line-clamp-2 min-h-10 text-sm leading-6 text-stone-600">{{ $menu->deskripsi }}</p>
        @else
            <p class="mt-2 min-h-10 text-sm leading-6 text-stone-500">Menu pilihan kantin hari ini.</p>
        @endif

        <div class="mt-auto flex items-end justify-between gap-3 pt-4">
            <p class="text-lg font-bold text-stone-900">
                Rp {{ number_format($menu->harga, 0, ',', '.') }}
            </p>

            @if ($menu->reviews_count > 0)
                <p class="flex items-center gap-1 text-xs font-medium text-amber-700">
                    <svg class="h-3.5 w-3.5 fill-amber-500" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" />
                    </svg>
                    {{ number_format((float) $menu->reviews_avg_rating, 1) }}
                    <span class="text-stone-500">({{ $menu->reviews_count }})</span>
                </p>
            @elseif ($popular)
                <p class="text-xs font-medium text-stone-600">{{ number_format($menu->jumlah_terjual) }} terjual</p>
            @endif
        </div>
        <a href="{{ route('menu.detail', $menu) }}"
            class="mt-3 inline-flex min-h-10 items-center text-sm font-semibold text-amber-800 hover:underline">
            Lihat detail &amp; ulasan <span class="ml-1" aria-hidden="true">→</span>
        </a>
    </div>
</article>
