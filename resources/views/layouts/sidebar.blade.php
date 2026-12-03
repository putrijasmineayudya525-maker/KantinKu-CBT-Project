<aside class="w-64 bg-white min-h-screen px-6 py-8 flex flex-col">

    <!-- LOGO -->
    <div class="flex items-center gap-4 mb-8 px-2">
        <div class="text-gray-800">
            <!-- Garpu & Sendok -->
            <svg width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M11 4V16" stroke="#B8B0C8" stroke-width="2.5" stroke-linecap="round" />
                <path d="M8 4V11" stroke="#B8B0C8" stroke-width="2.5" stroke-linecap="round" />
                <path d="M14 4V11" stroke="#B8B0C8" stroke-width="2.5" stroke-linecap="round" />
                <path d="M11 16V34" stroke="#B8B0C8" stroke-width="2.5" stroke-linecap="round" />
                <path d="M25 4V34" stroke="#B8B0C8" stroke-width="2.5" stroke-linecap="round" />
                <path d="M25 4C21 8 21 15 25 18" stroke="#B8B0C8" stroke-width="2.5" stroke-linecap="round" />
            </svg>
        </div>

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                KantinKu
            </h1>
            <p class="text-gray-500 text-lg">
                {{ Auth::user()->hasActiveTemporaryAdminAccess() ? 'Petugas Kantin' : 'Admin Kantin' }}
            </p>
        </div>
    </div>

    <a href="{{ route('profile.show') }}" aria-label="Lihat profil {{ Auth::user()->name }}"
        class="mb-8 flex items-center gap-3 rounded-2xl bg-amber-50 p-3 transition hover:bg-amber-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-700">
        @if (Auth::user()->avatar)
            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt=""
                class="h-12 w-12 rounded-full object-cover ring-2 ring-white">
        @else
            <span
                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-white text-lg font-bold text-amber-900"
                aria-hidden="true">
                {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
            </span>
        @endif
        <span class="min-w-0">
            <span class="block truncate text-sm font-bold text-gray-900">{{ Auth::user()->name }}</span>
            <span class="block text-xs capitalize text-gray-500">Profil {{ Auth::user()->role }}</span>
        </span>
    </a>

    <!-- MENU -->
    <nav class="space-y-3">
        @if (Auth::user()->role === 'admin')

        <!-- DASHBOARD -->
        <a href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-4 px-4 py-4 rounded-2xl transition
            {{ request()->routeIs('admin.dashboard') ? 'bg-amber-50 text-gray-800' : 'text-gray-600 hover:bg-amber-50' }}">

            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7" rx="1" />
                <rect x="14" y="3" width="7" height="7" rx="1" />
                <rect x="3" y="14" width="7" height="7" rx="1" />
                <rect x="14" y="14" width="7" height="7" rx="1" />
            </svg>

            <span class="text-lg font-semibold">
                Dashboard
            </span>
        </a>


        <!-- KELOLA MENU -->
        <a href="{{ route('admin.menu') }}"
            class="flex items-center gap-4 px-4 py-4 rounded-2xl transition
            {{ request()->routeIs('admin.menu*') ? 'bg-amber-50 text-gray-800' : 'text-gray-600 hover:bg-amber-50' }}">

            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path
                    d="M4 5.5C4 4.67 4.67 4 5.5 4H10c1.1 0 2 .9 2 2v14c-.8-.7-1.8-1-3-1H5.5A1.5 1.5 0 0 1 4 17.5v-12z" />
                <path
                    d="M20 5.5c0-.83-.67-1.5-1.5-1.5H14c-1.1 0-2 .9-2 2v14c.8-.7 1.8-1 3-1h3.5a1.5 1.5 0 0 0 1.5-1.5v-12z" />
            </svg>

            <span class="text-lg font-semibold">
                Kelola Menu
            </span>
        </a>
        <!-- KELOLA STOK -->
        <a href="{{ route('admin.stok') }}"
            class="flex items-center gap-4 px-4 py-4 rounded-2xl transition
            {{ request()->routeIs('admin.stok*') ? 'bg-amber-50 text-gray-800' : 'text-gray-600 hover:bg-amber-50' }}">

            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 8.5 12 4 3 8.5 12 13l9-4.5z" />
                <path d="M3 8.5V16l9 4.5 9-4.5V8.5" />
                <path d="M12 13v7.5" />
                <path d="M7.5 6.25 16.5 11" />
            </svg>

            <span class="text-lg font-semibold">
                Kelola Stok
            </span>
        </a>

        <a href="{{ route('admin.operating-hours') }}"
            class="flex items-center gap-4 px-4 py-4 rounded-2xl transition
            {{ request()->routeIs('admin.operating-hours*') ? 'bg-amber-50 text-gray-800' : 'text-gray-600 hover:bg-amber-50' }}">
            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 7v5l3 2" />
            </svg>
            <span class="text-lg font-semibold">Jam Operasional</span>
        </a>

        <a href="{{ route('admin.announcements') }}"
            class="flex items-center gap-4 px-4 py-4 rounded-2xl transition
            {{ request()->routeIs('admin.announcements*') ? 'bg-amber-50 text-gray-800' : 'text-gray-600 hover:bg-amber-50' }}">
            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 11V5a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H9l-5 4v-9z" />
                <path d="M8 8h8M8 12h5" />
            </svg>
            <span class="text-lg font-semibold">Informasi Kantin</span>
        </a>

        <a href="{{ route('admin.petugas-p5.index') }}"
            class="flex items-center gap-4 px-4 py-4 rounded-2xl transition
            {{ request()->routeIs('admin.petugas-p5.*') ? 'bg-amber-50 text-gray-800' : 'text-gray-600 hover:bg-amber-50' }}">
            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="8" r="3" />
                <path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                <path d="M16 11h5m-2.5-2.5v5" />
            </svg>
            <span class="text-lg font-semibold">Petugas P5</span>
        </a>

        <a href="{{ route('admin.petugas-kantin.index') }}"
            class="flex items-center gap-4 px-4 py-4 rounded-2xl transition
            {{ request()->routeIs('admin.petugas-kantin.*') ? 'bg-amber-50 text-gray-800' : 'text-gray-600 hover:bg-amber-50' }}">
            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="8" r="3" />
                <path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                <path d="M16 11h5m-2.5-2.5v5" />
            </svg>
            <span class="text-lg font-semibold">Akses Petugas</span>
        </a>

        <!-- PENGGUNA -->
        <a href="{{ route('admin.pengguna') }}"
            class="flex items-center gap-4 px-4 py-4 rounded-2xl transition
            {{ request()->routeIs('admin.pengguna*') ? 'bg-amber-50 text-gray-800' : 'text-gray-600 hover:bg-amber-50' }}">

            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="8" r="3" />
                <path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                <circle cx="17" cy="9" r="2.5" />
                <path d="M15 14c2.8.2 5 2.5 5 5" />
            </svg>

            <span class="text-lg font-semibold">
                Pengguna
            </span>
        </a>

        @elseif (Auth::user()->hasActiveTemporaryAdminAccess())
            <a href="{{ route('admin.stok') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-4 transition
                {{ request()->routeIs('admin.stok*') ? 'bg-amber-50 text-gray-800' : 'text-gray-600 hover:bg-amber-50' }}">
                <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 8.5 12 4 3 8.5 12 13l9-4.5z" />
                    <path d="M3 8.5V16l9 4.5 9-4.5V8.5" />
                    <path d="M12 13v7.5" />
                    <path d="M7.5 6.25 16.5 11" />
                </svg>
                <span class="text-lg font-semibold">Kelola Stok</span>
            </a>
        @endif
    </nav>
</aside>
