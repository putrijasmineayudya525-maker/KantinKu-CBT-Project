@extends('layouts.app')

@section('title', 'Menu Kantin | KantinKu')

@section('content')
    <div class="min-h-screen bg-[#f7f6f2]">
        @include('layouts.navbar')

        <a href="#menu-list"
            class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-white focus:px-4 focus:py-3 focus:text-stone-900 focus:shadow-lg">
            Langsung ke daftar menu
        </a>

        <main class="mx-auto max-w-7xl px-4 pb-16 pt-6 sm:px-6 sm:pt-10 lg:px-8">
            <section
                class="relative isolate overflow-hidden rounded-[1.75rem] border border-[#e8dfd1] bg-[#eee9df] px-6 py-8 text-stone-900 sm:px-9 sm:py-10 lg:px-12">
                <div class="absolute -right-16 -top-24 -z-10 h-72 w-72 rounded-full bg-amber-300/20 blur-3xl"
                aria-hidden="true"></div>

                <div class="grid items-center gap-6 md:grid-cols-[minmax(0,1fr)_auto]">
                    <div class="max-w-2xl">
                        <p class="mb-3 inline-flex items-center gap-2 rounded-full border border-amber-800/15 bg-white/70 px-3 py-1.5 text-sm font-semibold text-amber-900">
                            <span class="h-2 w-2 rounded-full bg-amber-700" aria-hidden="true"></span>
                            Menu KantinKu
                        </p>

                        <h1 class="text-3xl font-bold leading-tight tracking-tight text-stone-900 sm:text-4xl">
                            Makan enak, hati senang.
                        </h1>
                        <p class="mt-3 max-w-xl text-base leading-7 text-stone-700">
                            Jelajahi pilihan makanan dan minuman kantin. Cari yang kamu suka, tanpa terburu-buru.
                        </p>
                    </div>

                    <div class="hidden h-28 w-28 items-center justify-center rounded-full border border-amber-900/10 bg-white/50 md:flex"
                        aria-hidden="true">
                        <svg class="h-16 w-16 text-amber-800" viewBox="0 0 80 80" fill="none">
                            <circle cx="40" cy="40" r="25" stroke="currentColor" stroke-width="2.5" />
                            <circle cx="40" cy="40" r="17" stroke="currentColor" stroke-width="1.5" opacity=".55" />
                            <path d="M12 18v19m-5-19v9m10-9v9m-5 1v18m50-28v28m0-28c-6 7-6 14 0 17"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                        </svg>
                    </div>
                </div>
            </section>

            <section class="mt-6 rounded-2xl border border-stone-200/80 bg-white p-4 shadow-sm sm:p-5"
                aria-label="Cari dan filter menu">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                    <div class="w-full lg:max-w-md">
                        <label for="searchMenu" class="mb-2 block text-sm font-semibold text-stone-800">
                            Cari menu
                        </label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-stone-500"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m20 20-4-4"></path>
                            </svg>
                            <input type="search" id="searchMenu" autocomplete="off"
                                placeholder="Contoh: nasi goreng"
                                class="h-12 w-full rounded-xl border border-stone-300 bg-[#fbfaf8] pl-12 pr-12 text-base text-stone-900 placeholder:text-stone-500 focus:border-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-700/25">
                            <button type="button" id="clearSearch" aria-label="Hapus kata pencarian"
                                class="absolute right-1 top-1/2 hidden h-11 w-11 -translate-y-1/2 items-center justify-center rounded-lg text-stone-500 transition hover:bg-stone-200 hover:text-stone-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700"
                                title="Hapus pencarian">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                    <path d="m18 6-12 12M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <p id="filterLabel" class="mb-2 text-sm font-semibold text-stone-800">Tampilkan kategori</p>
                        <div class="flex flex-wrap gap-2" role="group" aria-labelledby="filterLabel">
                            <button type="button" data-category-filter="Semua" aria-pressed="true"
                                class="category-filter min-h-11 rounded-full border border-stone-800 bg-stone-800 px-5 text-sm font-semibold text-white transition-colors hover:bg-stone-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700 focus-visible:ring-offset-2 motion-reduce:transition-none">
                                Semua
                            </button>
                            <button type="button" data-category-filter="Makanan" aria-pressed="false"
                                class="category-filter min-h-11 rounded-full border border-stone-300 bg-white px-5 text-sm font-semibold text-stone-700 transition-colors hover:border-stone-500 hover:bg-stone-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700 focus-visible:ring-offset-2 motion-reduce:transition-none">
                                Makanan
                            </button>
                            <button type="button" data-category-filter="Minuman" aria-pressed="false"
                                class="category-filter min-h-11 rounded-full border border-stone-300 bg-white px-5 text-sm font-semibold text-stone-700 transition-colors hover:border-stone-500 hover:bg-stone-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700 focus-visible:ring-offset-2 motion-reduce:transition-none">
                                Minuman
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex min-h-8 flex-wrap items-center justify-between gap-2 border-t border-stone-100 pt-4">
                    <p id="menuCount" class="text-sm text-stone-600" role="status" aria-live="polite" aria-atomic="true">
                        {{ $menus->whereIn('kategori', ['Makanan', 'Minuman'])->count() }} menu tersedia
                    </p>
                    <button type="button" id="resetFilters"
                        class="hidden min-h-11 items-center rounded-lg px-3 text-sm font-semibold text-amber-900 underline decoration-amber-700/40 underline-offset-4 transition hover:bg-amber-50 hover:decoration-amber-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700">
                        Atur ulang pencarian
                    </button>
                </div>
            </section>

            <div id="noSearchResults"
                class="mt-6 hidden rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-10 text-center"
                role="status" aria-live="polite">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-900"
                    aria-hidden="true">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-4-4"></path>
                    </svg>
                </div>
                <h2 class="mt-4 text-lg font-bold text-stone-900">Menu belum ketemu</h2>
                <p class="mt-1 text-sm text-stone-600">Coba kata kunci atau kategori lain.</p>
                <button type="button" data-reset-filters
                    class="mt-4 inline-flex min-h-11 items-center justify-center rounded-xl bg-stone-800 px-5 text-sm font-semibold text-white transition hover:bg-stone-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700 focus-visible:ring-offset-2">
                    Tampilkan semua menu
                </button>
            </div>

            <div id="noMenusAvailable"
                class="@if ($menus->whereIn('kategori', ['Makanan', 'Minuman'])->isNotEmpty()) hidden @endif mt-6 rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-10 text-center">
                <h2 class="text-lg font-bold text-stone-900">Menu sedang disiapkan</h2>
                <p class="mt-1 text-sm text-stone-600">Belum ada menu yang tersedia untuk ditampilkan.</p>
            </div>

            <div id="menu-list" class="mt-8 space-y-10">
                @foreach (['Makanan', 'Minuman'] as $kategori)
                    @php
                        $menuKategori = $menus->where('kategori', $kategori);
                    @endphp

                    @if ($menuKategori->isNotEmpty())
                        <section class="menu-category-section scroll-mt-8" data-category-section="{{ $kategori }}"
                            aria-labelledby="heading-{{ strtolower($kategori) }}">
                            <div class="mb-4 flex items-end justify-between gap-4">
                                <div>
                                    <h2 id="heading-{{ strtolower($kategori) }}"
                                        class="text-2xl font-bold tracking-tight text-stone-900">
                                        {{ $kategori }}
                                    </h2>
                                    <p class="mt-1 text-sm text-stone-600">Pilihan {{ strtolower($kategori) }} kantin</p>
                                </div>
                                <span data-category-count="{{ $kategori }}"
                                    class="rounded-full bg-white px-3 py-1.5 text-sm font-medium text-stone-700 ring-1 ring-stone-200">
                                    {{ $menuKategori->count() }} menu
                                </span>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($menuKategori as $menu)
                                    <x-menu-card :menu="$menu" :popular="$menuTerlaris->contains('id', $menu->id)"
                                        :filterable="true" :favorite-menu-ids="$favoriteMenuIds" />
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endforeach
            </div>
        </main>
    </div>

    <script>
        const searchInput = document.getElementById('searchMenu');
        const clearSearchButton = document.getElementById('clearSearch');
        const resetFiltersButton = document.getElementById('resetFilters');
        const showAllButton = document.querySelector('[data-reset-filters]');
        const menuCards = Array.from(document.querySelectorAll('[data-menu-card]'));
        const categoryButtons = Array.from(document.querySelectorAll('[data-category-filter]'));
        const menuCount = document.getElementById('menuCount');
        const noSearchResults = document.getElementById('noSearchResults');
        const noMenusAvailable = document.getElementById('noMenusAvailable');
        let activeCategory = 'Semua';

        function resetMenuFilters() {
            searchInput.value = '';
            activeCategory = 'Semua';

            categoryButtons.forEach((button) => {
                const isActive = button.dataset.categoryFilter === activeCategory;
                const activeClasses = ['border-stone-800', 'bg-stone-800', 'text-white', 'hover:bg-stone-700'];
                const inactiveClasses = [
                    'border-stone-300',
                    'bg-white',
                    'text-stone-700',
                    'hover:border-stone-500',
                    'hover:bg-stone-50',
                ];

                button.setAttribute('aria-pressed', String(isActive));
                activeClasses.forEach((className) => button.classList.toggle(className, isActive));
                inactiveClasses.forEach((className) => button.classList.toggle(className, !isActive));
            });

            updateMenuList();
            searchInput.focus();
        }

        function updateMenuList() {
            const keyword = searchInput.value.trim().toLocaleLowerCase('id');
            const isFiltering = keyword !== '' || activeCategory !== 'Semua';
            let visibleCount = 0;

            menuCards.forEach((card) => {
                const matchesName = card.dataset.searchText.toLocaleLowerCase('id').includes(keyword);
                const matchesCategory = activeCategory === 'Semua' || card.dataset.category === activeCategory;
                const isVisible = matchesName && matchesCategory;

                card.classList.toggle('hidden', !isVisible);
                visibleCount += isVisible ? 1 : 0;
            });

            document.querySelectorAll('[data-category-section]').forEach((section) => {
                const visibleCards = section.querySelectorAll('[data-menu-card]:not(.hidden)').length;
                section.classList.toggle('hidden', visibleCards === 0);
                section.querySelector('[data-category-count]').textContent = `${visibleCards} menu`;
            });

            menuCount.textContent = isFiltering
                ? `${visibleCount} menu ditemukan`
                : `${visibleCount} menu tersedia`;
            noSearchResults.classList.toggle('hidden', visibleCount > 0 || !isFiltering);
            noMenusAvailable.classList.toggle('hidden', menuCards.length > 0);
            clearSearchButton.classList.toggle('hidden', keyword === '');
            clearSearchButton.classList.toggle('inline-flex', keyword !== '');
            resetFiltersButton.classList.toggle('hidden', !isFiltering);
            resetFiltersButton.classList.toggle('inline-flex', isFiltering);
        }

        categoryButtons.forEach((button) => {
            button.addEventListener('click', () => {
                activeCategory = button.dataset.categoryFilter;

                categoryButtons.forEach((categoryButton) => {
                    const isActive = categoryButton === button;
                    const activeClasses = ['border-stone-800', 'bg-stone-800', 'text-white', 'hover:bg-stone-700'];
                    const inactiveClasses = [
                        'border-stone-300',
                        'bg-white',
                        'text-stone-700',
                        'hover:border-stone-500',
                        'hover:bg-stone-50',
                    ];

                    categoryButton.setAttribute('aria-pressed', String(isActive));
                    activeClasses.forEach((className) => categoryButton.classList.toggle(className, isActive));
                    inactiveClasses.forEach((className) => categoryButton.classList.toggle(className, !isActive));
                });

                updateMenuList();
            });
        });

        clearSearchButton.addEventListener('click', () => {
            searchInput.value = '';
            updateMenuList();
            searchInput.focus();
        });

        resetFiltersButton.addEventListener('click', resetMenuFilters);
        showAllButton?.addEventListener('click', resetMenuFilters);
        searchInput.addEventListener('input', updateMenuList);
        updateMenuList();
    </script>
    <x-footer />
@endsection
