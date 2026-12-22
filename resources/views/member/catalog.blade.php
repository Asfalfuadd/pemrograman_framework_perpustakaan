<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight">
                    Katalog Koleksi Perpustakaan
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Telusuri koleksi buku dan cari judul yang Anda butuhkan.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <form action="{{ route('member.catalog') }}" method="GET" class="bg-white p-5 rounded-lg border border-gray-200 flex flex-col md:flex-row gap-3">
                <div class="flex-1">
                    <label for="search" class="sr-only">Cari judul atau penulis</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Cari judul atau penulis buku..." class="block w-full rounded-md border border-gray-300 text-sm py-2 px-3 focus:border-teal-500 focus:ring-teal-500">
                </div>
                <div class="md:w-48">
                    <label for="category" class="sr-only">Kategori</label>
                    <select name="category" id="category" class="block w-full rounded-md border border-gray-300 text-sm py-2 px-3 focus:border-teal-500 focus:ring-teal-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                    </svg>
                    Cari
                </button>
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                @forelse($books as $book)
                    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden flex flex-col">
                        <div class="h-48 bg-gray-100 flex items-center justify-center overflow-hidden">
                            @if($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-xs text-gray-400 font-medium">Tanpa Cover</span>
                            @endif
                        </div>
                        <div class="p-4 flex-1 flex flex-col">
                            <span class="text-xs font-semibold text-teal-600 uppercase">{{ $book->category->name }}</span>
                            <h3 class="font-bold text-gray-900 mt-1 line-clamp-2">{{ $book->title }}</h3>
                            <p class="text-xs text-gray-500 mt-1">{{ $book->author }} ({{ $book->year }})</p>
                            <div class="mt-auto pt-3 flex justify-between items-center text-xs">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset
                                    {{ $book->stock > 0 ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-red-50 text-red-700 ring-red-600/20' }}">
                                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        @if($book->stock > 0)
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                        @else
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                                        @endif
                                    </svg>
                                    {{ $book->stock > 0 ? 'Tersedia (' . $book->stock . ')' : 'Stok Habis' }}
                                </span>
                                <a href="{{ route('member.catalog.show', $book) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-teal-600 hover:text-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 rounded">
                                    Detail
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <x-empty-state
                            :title="'Tidak ada buku yang cocok'"
                            :description="request('search') ? 'Coba ubah kata kunci pencarian atau pilih kategori lain.' : 'Koleksi buku masih kosong.'"
                            icon="search"
                        >
                            @if(request('search') || request('category'))
                                <a href="{{ route('member.catalog') }}" class="inline-flex items-center gap-1.5 rounded-md bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                                    Reset Filter
                                </a>
                            @endif
                        </x-empty-state>
                    </div>
                @endforelse
            </div>

            <div>{{ $books->links() }}</div>

        </div>
    </div>
</x-app-layout>
