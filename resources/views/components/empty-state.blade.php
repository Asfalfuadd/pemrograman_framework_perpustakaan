@props([
    'title' => 'Tidak ada data',
    'description' => 'Belum ada data untuk ditampilkan.',
    'icon' => 'inbox',
])

<div class="flex flex-col items-center justify-center px-6 py-16 text-center">
    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400">
        @if ($icon === 'book')
            <svg class="h-7 w-7" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path d="M10.75 16.82A7.462 7.462 0 0015 17.5c.42 0 .83-.04 1.22-.11a.75.75 0 01.78.75V17a.75.75 0 01-.66.74c-.44.06-.89.1-1.34.1a9.07 9.07 0 01-4.25-1.02zM9.25 16.82A9.07 9.07 0 015 17.9c-.45 0-.9-.04-1.34-.1A.75.75 0 013 17.07V17a.75.75 0 01.78-.75c.39.07.8.11 1.22.11 1.57 0 3.04-.4 4.25-1.02z" />
                <path d="M2.25 3.5a.75.75 0 00-.75.75v.36c0 2.1 1.7 3.79 3.8 3.79.9 0 1.72-.31 2.37-.84a5.27 5.27 0 001.58-1.05 5.27 5.27 0 001.58 1.05c.65.53 1.47.84 2.37.84 2.1 0 3.8-1.69 3.8-3.79v-.36a.75.75 0 00-.75-.75H2.25zM2.25 8.25a.75.75 0 00-.75.75v4.5c0 2.1 1.7 3.79 3.8 3.79 1.28 0 2.42-.63 3.13-1.6a4.7 4.7 0 01.57-.75 4.7 4.7 0 01.57.75c.71.97 1.85 1.6 3.13 1.6 2.1 0 3.8-1.69 3.8-3.79V9a.75.75 0 00-.75-.75H2.25z" />
            </svg>
        @elseif ($icon === 'search')
            <svg class="h-7 w-7" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
            </svg>
        @elseif ($icon === 'list')
            <svg class="h-7 w-7" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M6 3.75A2.75 2.75 0 018.75 1h2.5A2.75 2.75 0 0114 3.75v.443c.572.055 1.086.248 1.521.648A2.75 2.75 0 0117 6.5v9.75A2.75 2.75 0 0114.25 19h-8.5A2.75 2.75 0 013 16.25V6.5a2.75 2.75 0 011.479-2.407A2.75 2.75 0 016 3.75zM9.75 2.5a1.25 1.25 0 00-1.25 1.25V4h5v-.25A1.25 1.25 0 0012.25 2.5h-2.5zM7 8.25A.75.75 0 017.75 7.5h4.5a.75.75 0 010 1.5h-4.5A.75.75 0 017 8.25zm0 3.5a.75.75 0 01.75-.75h4.5a.75.75 0 010 1.5h-4.5a.75.75 0 01-.75-.75zm0 3.5a.75.75 0 01.75-.75h4.5a.75.75 0 010 1.5h-4.5A.75.75 0 017 15.25z" clip-rule="evenodd" />
            </svg>
        @else
            <svg class="h-7 w-7" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M1 11.27c0-.246.033-.492.099-.73l1.523-5.52A2.75 2.75 0 015.273 3h9.454a2.75 2.75 0 012.651 2.019l1.523 5.52c.066.239.099.485.099.732V15a2 2 0 01-2 2H3a2 2 0 01-2-2v-3.73zm3.068-5.852A1.25 1.25 0 015.273 4.5h9.454a1.25 1.25 0 011.205.918l1.523 5.52c.006.02.01.041.015.062H14a1 1 0 00-.86.49l-.606 1.02a1 1 0 01-.86.49H8.236a1 1 0 01-.86-.49l-.606-1.02a1 1 0 00-.86-.49H3.6c.005-.02.009-.042.015-.062l1.523-5.52z" clip-rule="evenodd" />
            </svg>
        @endif
    </span>
    <h3 class="mt-4 text-sm font-semibold text-gray-900">{{ $title }}</h3>
    <p class="mt-1 max-w-sm text-sm text-gray-500">{{ $description }}</p>
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
