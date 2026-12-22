<nav x-data="{ open: false }" class="sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-700 text-white shadow-sm">
                            <svg class="h-5 w-5" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M208,24H72A32,32,0,0,0,40,56V224a8,8,0,0,0,8,8H192a8,8,0,0,0,0-16H56a16,16,0,0,1,16-16H208a8,8,0,0,0,8-8V32A8,8,0,0,0,208,24Zm-8,160H72a31.82,31.82,0,0,0-16,4.29V56A16,16,0,0,1,72,40H200Z"></path>
                            </svg>
                        </span>
                        <span class="text-lg font-bold tracking-tight text-gray-900">SIMPUS</span>
                    </a>
                </div>
                <div class="hidden space-x-1 sm:-my-px sm:ms-8 sm:flex sm:items-center">
                    @if (Auth::user()->role === 'admin')
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            <svg class="h-5 w-5" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M216,40H40A16,16,0,0,0,24,56V200a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A16,16,0,0,0,216,40ZM112,176H80a8,8,0,0,1-8-8V144a8,8,0,0,1,8-8h32a8,8,0,0,1,8,8v24A8,8,0,0,1,112,176Zm0-64H80a8,8,0,0,1-8-8V88a8,8,0,0,1,8-8h32a8,8,0,0,1,8,8v16A8,8,0,0,1,112,112Zm72,64H144a8,8,0,0,1-8-8V144a8,8,0,0,1,8-8h40a8,8,0,0,1,8,8v24A8,8,0,0,1,184,176Zm0-64H144a8,8,0,0,1-8-8V88a8,8,0,0,1,8-8h40a8,8,0,0,1,8,8v16A8,8,0,0,1,184,112Z"></path>
                            </svg>
                            Dashboard
                        </x-nav-link>
                        <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                            <svg class="h-5 w-5" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M224,48H32a8,8,0,0,0-8,8V192a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A8,8,0,0,0,224,48ZM40,112H80v32H40Zm56,0H216v32H96ZM216,64V96H40V64ZM40,160H80v32H40Zm176,32H96V160H216v32Z"></path>
                            </svg>
                            Kategori
                        </x-nav-link>
                        <x-nav-link :href="route('admin.books.index')" :active="request()->routeIs('admin.books.*')">
                            <svg class="h-5 w-5" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M208,24H72A32,32,0,0,0,40,56V224a8,8,0,0,0,8,8H192a8,8,0,0,0,0-16H56a16,16,0,0,1,16-16H208a8,8,0,0,0,8-8V32A8,8,0,0,0,208,24Zm-8,160H72a31.82,31.82,0,0,0-16,4.29V56A16,16,0,0,1,72,40H200Z"></path>
                            </svg>
                            Koleksi Buku
                        </x-nav-link>
                        <x-nav-link :href="route('admin.loans.index')" :active="request()->routeIs('admin.loans.*')">
                            <svg class="h-5 w-5" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M224,48H32a8,8,0,0,0-8,8V192a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A8,8,0,0,0,224,48ZM128,72a32,32,0,1,1-32,32A32,32,0,0,1,128,72ZM40,192V168.27A48,48,0,0,1,88,128a40.81,40.81,0,0,1,40,40,40.81,40.81,0,0,1,40-40,48,48,0,0,1,48,40.27V192Z"></path>
                            </svg>
                            Peminjaman
                        </x-nav-link>
                        <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
                            <svg class="h-5 w-5" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M230.93,220a8,8,0,0,1-6.93,4H32a8,8,0,0,1-6.92-12c15.23-26.33,38.7-45.21,66.09-54.16a72,72,0,1,1,73.66,0c27.39,8.95,50.86,27.83,66.09,54.16A8,8,0,0,1,230.93,220Z"></path>
                            </svg>
                            Profil
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('member.catalog')" :active="request()->routeIs('member.catalog*')">
                            <svg class="h-5 w-5" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M208,24H72A32,32,0,0,0,40,56V224a8,8,0,0,0,8,8H192a8,8,0,0,0,0-16H56a16,16,0,0,1,16-16H208a8,8,0,0,0,8-8V32A8,8,0,0,0,208,24Zm-8,160H72a31.82,31.82,0,0,0-16,4.29V56A16,16,0,0,1,72,40H200Z"></path>
                            </svg>
                            Katalog Buku
                        </x-nav-link>
                        <x-nav-link :href="route('member.history')" :active="request()->routeIs('member.history')">
                            <svg class="h-5 w-5" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm40-88a8,8,0,0,1-8,8H128a8,8,0,0,1-8-8V88a8,8,0,0,1,16,0v32h24A8,8,0,0,1,168,128Z"></path>
                            </svg>
                            Riwayat Pinjam
                        </x-nav-link>
                        <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
                            <svg class="h-5 w-5" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M230.93,220a8,8,0,0,1-6.93,4H32a8,8,0,0,1-6.92-12c15.23-26.33,38.7-45.21,66.09-54.16a72,72,0,1,1,73.66,0c27.39,8.95,50.86,27.83,66.09,54.16A8,8,0,0,1,230.93,220Z"></path>
                            </svg>
                            Profil
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-teal-50 px-2.5 py-1 text-xs font-medium text-teal-700 ring-1 ring-inset ring-teal-600/20 me-3">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                        <path d="M230.93,220a8,8,0,0,1-6.93,4H32a8,8,0,0,1-6.92-12c15.23-26.33,38.7-45.21,66.09-54.16a72,72,0,1,1,73.66,0c27.39,8.95,50.86,27.83,66.09,54.16A8,8,0,0,1,230.93,220Z"></path>
                    </svg>
                    {{ ucfirst(Auth::user()->role) }}
                </span>
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-900 border border-transparent hover:border-gray-200 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-teal-700 text-white text-xs font-semibold uppercase">
                                {{ mb_substr(Auth::user()->name, 0, 1) }}
                            </span>
                            <span class="hidden md:inline">{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 text-gray-400" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"></path>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
                            <span class="flex items-center gap-2">
                                <svg class="h-4 w-4 text-gray-400" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                    <path d="M230.93,220a8,8,0,0,1-6.93,4H32a8,8,0,0,1-6.92-12c15.23-26.33,38.7-45.21,66.09-54.16a72,72,0,1,1,73.66,0c27.39,8.95,50.86,27.83,66.09,54.16A8,8,0,0,1,230.93,220Z"></path>
                                </svg>
                                Profil
                            </span>
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                <span class="flex items-center gap-2">
                                    <svg class="h-4 w-4 text-gray-400" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                        <path d="M120,216a8,8,0,0,1-8,8H48a8,8,0,0,1-8-8V40a8,8,0,0,1,8-8h64a8,8,0,0,1,0,16H56V208h56A8,8,0,0,1,120,216Zm109.66-93.66-40-40a8,8,0,0,0-11.32,11.32L204.69,120H112a8,8,0,0,0,0,16h92.69l-26.35,26.34a8,8,0,0,0,11.32,11.32l40-40A8,8,0,0,0,229.66,122.34Z"></path>
                                    </svg>
                                    Log Out
                                </span>
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex h-11 w-11 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-50 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-500" aria-label="Buka menu navigasi">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
            <div class="pt-2 pb-3 space-y-1">
                @if (Auth::user()->role === 'admin')
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                            <path d="M216,40H40A16,16,0,0,0,24,56V200a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A16,16,0,0,0,216,40ZM112,176H80a8,8,0,0,1-8-8V144a8,8,0,0,1,8-8h32a8,8,0,0,1,8,8v24A8,8,0,0,1,112,176Zm0-64H80a8,8,0,0,1-8-8V88a8,8,0,0,1,8-8h32a8,8,0,0,1,8,8v16A8,8,0,0,1,112,112Zm72,64H144a8,8,0,0,1-8-8V144a8,8,0,0,1,8-8h40a8,8,0,0,1,8,8v24A8,8,0,0,1,184,176Zm0-64H144a8,8,0,0,1-8-8V88a8,8,0,0,1,8-8h40a8,8,0,0,1,8,8v16A8,8,0,0,1,184,112Z"></path>
                        </svg>
                        Dashboard
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                            <path d="M224,48H32a8,8,0,0,0-8,8V192a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A8,8,0,0,0,224,48ZM40,112H80v32H40Zm56,0H216v32H96ZM216,64V96H40V64ZM40,160H80v32H40Zm176,32H96V160H216v32Z"></path>
                        </svg>
                        Kategori
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.books.index')" :active="request()->routeIs('admin.books.*')">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                            <path d="M208,24H72A32,32,0,0,0,40,56V224a8,8,0,0,0,8,8H192a8,8,0,0,0,0-16H56a16,16,0,0,1,16-16H208a8,8,0,0,0,8-8V32A8,8,0,0,0,208,24Zm-8,160H72a31.82,31.82,0,0,0-16,4.29V56A16,16,0,0,1,72,40H200Z"></path>
                        </svg>
                        Koleksi Buku
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.loans.index')" :active="request()->routeIs('admin.loans.*')">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                            <path d="M224,48H32a8,8,0,0,0-8,8V192a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A8,8,0,0,0,224,48ZM128,72a32,32,0,1,1-32,32A32,32,0,0,1,128,72ZM40,192V168.27A48,48,0,0,1,88,128a40.81,40.81,0,0,1,40,40,40.81,40.81,0,0,1,40-40,48,48,0,0,1,48,40.27V192Z"></path>
                        </svg>
                        Peminjaman
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                            <path d="M230.93,220a8,8,0,0,1-6.93,4H32a8,8,0,0,1-6.92-12c15.23-26.33,38.7-45.21,66.09-54.16a72,72,0,1,1,73.66,0c27.39,8.95,50.86,27.83,66.09,54.16A8,8,0,0,1,230.93,220Z"></path>
                        </svg>
                        Profil
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('member.catalog')" :active="request()->routeIs('member.catalog*')">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                            <path d="M208,24H72A32,32,0,0,0,40,56V224a8,8,0,0,0,8,8H192a8,8,0,0,0,0-16H56a16,16,0,0,1,16-16H208a8,8,0,0,0,8-8V32A8,8,0,0,0,208,24Zm-8,160H72a31.82,31.82,0,0,0-16,4.29V56A16,16,0,0,1,72,40H200Z"></path>
                        </svg>
                        Katalog Buku
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('member.history')" :active="request()->routeIs('member.history')">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                            <path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm40-88a8,8,0,0,1-8,8H128a8,8,0,0,1-8-8V88a8,8,0,0,1,16,0v32h24A8,8,0,0,1,168,128Z"></path>
                        </svg>
                        Riwayat Pinjam
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                            <path d="M230.93,220a8,8,0,0,1-6.93,4H32a8,8,0,0,1-6.92-12c15.23-26.33,38.7-45.21,66.09-54.16a72,72,0,1,1,73.66,0c27.39,8.95,50.86,27.83,66.09,54.16A8,8,0,0,1,230.93,220Z"></path>
                        </svg>
                        Profil
                    </x-responsive-nav-link>
                @endif
            </div>
            <div class="pt-4 pb-1 border-t border-gray-200 px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                            <path d="M120,216a8,8,0,0,1-8,8H48a8,8,0,0,1-8-8V40a8,8,0,0,1,8-8h64a8,8,0,0,1,0,16H56V208h56A8,8,0,0,1,120,216Zm109.66-93.66-40-40a8,8,0,0,0-11.32,11.32L204.69,120H112a8,8,0,0,0,0,16h92.69l-26.35,26.34a8,8,0,0,0,11.32,11.32l40-40A8,8,0,0,0,229.66,122.34Z"></path>
                        </svg>
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
