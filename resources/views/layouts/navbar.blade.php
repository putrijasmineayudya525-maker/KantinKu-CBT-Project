<nav class="sticky top-0 z-50 border-b border-stone-200/80 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-4 gap-y-2 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}"
            class="inline-flex min-h-11 items-center gap-2 rounded-lg text-xl font-bold tracking-tight text-stone-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700"
            aria-label="KantinKu, beranda">
            <svg class="h-7 w-7 text-amber-800" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                <circle cx="16" cy="16" r="10" stroke="currentColor" stroke-width="2" />
                <circle cx="16" cy="16" r="6" stroke="currentColor" stroke-width="1.5" />
                <path d="M4 5v8m-2-8v4m4-4v4m-2 0v9m24-13v13m0-13c-4 4-4 8 0 10"
                    stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
            </svg>
            <span>KantinKu</span>
        </a>

        <div class="order-3 flex w-full flex-wrap justify-center gap-1 border-t border-stone-100 pt-2 text-sm font-medium md:order-none md:w-auto md:border-0 md:pt-0">
            <a href="{{ route('home') }}"
                aria-current="{{ request()->routeIs('home') ? 'page' : 'false' }}"
                class="inline-flex min-h-11 items-center rounded-lg px-3 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700 {{ request()->routeIs('home') ? 'bg-amber-50 text-amber-900' : 'text-stone-700 hover:bg-stone-100 hover:text-stone-950' }}">
                Home
            </a>
            <a href="{{ route('menu.semua') }}"
                aria-current="{{ request()->routeIs('menu.semua') ? 'page' : 'false' }}"
                class="inline-flex min-h-11 items-center rounded-lg px-3 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700 {{ request()->routeIs('menu.semua') ? 'bg-amber-50 text-amber-900' : 'text-stone-700 hover:bg-stone-100 hover:text-stone-950' }}">
                Menu Kantin
            </a>
            <a href="{{ route('tentang') }}"
                aria-current="{{ request()->routeIs('tentang') ? 'page' : 'false' }}"
                class="inline-flex min-h-11 items-center rounded-lg px-3 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700 {{ request()->routeIs('tentang') ? 'bg-amber-50 text-amber-900' : 'text-stone-700 hover:bg-stone-100 hover:text-stone-950' }}">
                Tentang
            </a>
        </div>

        <div class="ml-auto flex items-center gap-2">
            @guest
                <a href="{{ route('login') }}"
                    class="inline-flex min-h-11 items-center justify-center rounded-full px-3 text-sm font-semibold text-amber-900 transition-colors hover:bg-amber-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700 sm:px-4">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                    class="inline-flex min-h-11 items-center justify-center rounded-full bg-amber-800 px-4 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-amber-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700 focus-visible:ring-offset-2">
                    Daftar
                </a>
            @endguest

            @auth
                <a href="{{ route('profile.show') }}"
                    aria-label="Lihat profil {{ Auth::user()->name }}"
                    class="inline-flex min-h-11 items-center gap-2 rounded-full border border-stone-200 bg-white p-1 pr-3 transition-colors hover:bg-amber-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700">
                    @if (Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt=""
                            class="h-9 w-9 rounded-full object-cover">
                    @else
                        <span
                            class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-100 text-sm font-bold text-amber-900"
                            aria-hidden="true">
                            {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </span>
                    @endif
                    <span class="hidden max-w-32 truncate text-sm font-semibold text-stone-700 sm:inline">
                        {{ Auth::user()->name }}
                    </span>
                </a>
            @endauth
        </div>
    </div>
</nav>
