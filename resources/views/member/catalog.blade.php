<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Katalog Koleksi Perpustakaan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Filter & Search -->
            <form action="{{ route('member.catalog') }}" method="GET" class="bg-white p-4 rounded-lg shadow-sm flex flex-col md:flex-row gap-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau penulis buku..."
                       class="flex-1 rounded-md border-gray-300 text-sm">
                <select name="category" class="rounded-md border-gray-300 text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                    Cari
                </button>
            </form>

            <!-- Grid Buku -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($books as $book)
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden flex flex-col">
                        <div class="h-48 bg-gray-100 flex items-center justify-center">
                            @if($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-xs text-gray-400">Tanpa Cover</span>
                            @endif
                        </div>
                        <div class="p-4 flex-1 flex flex-col">
                            <span class="text-xs text-indigo-600 font-semibold">{{ $book->category->name }}</span>
                            <h3 class="font-bold text-gray-900 mt-1 line-clamp-1">{{ $book->title }}</h3>
                            <p class="text-xs text-gray-500 mt-1">{{ $book->author }} ({{ $book->year }})</p>
                            <div class="mt-auto pt-3 flex justify-between items-center text-xs">
                                <span class="{{ $book->stock > 0 ? 'text-green-600 font-semibold' : 'text-red-500' }}">
                                    {{ $book->stock > 0 ? 'Tersedia (' . $book->stock . ')' : 'Stok Habis' }}
                                </span>
                                <a href="{{ route('member.catalog.show', $book) }}" class="text-indigo-600 hover:underline font-semibold">
                                    Detail →
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-8 rounded-lg text-center text-gray-500">
                        Tidak ada buku yang sesuai dengan pencarian.
                    </div>
                @endforelse
            </div>

            <div>{{ $books->links() }}</div>
        </div>
    </div>
</x-app-layout>
