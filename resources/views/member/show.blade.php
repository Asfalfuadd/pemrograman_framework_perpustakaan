<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Detail Koleksi</h2>
            <a href="{{ route('member.catalog') }}" class="text-sm text-indigo-600 hover:underline">← Kembali ke katalog</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm flex flex-col md:flex-row gap-6">
                <div class="w-full md:w-1/3">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" class="w-full rounded shadow object-cover">
                    @else
                        <div class="w-full h-64 bg-gray-200 rounded flex items-center justify-center text-gray-500">Tidak ada cover</div>
                    @endif
                </div>
                <div class="w-full md:w-2/3 space-y-3">
                    <span class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded text-xs font-semibold">{{ $book->category->name }}</span>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $book->title }}</h3>
                    <p class="text-sm text-gray-600">Penulis: <span class="font-semibold text-gray-800">{{ $book->author }}</span></p>
                    <p class="text-sm text-gray-600">Penerbit: <span class="font-semibold text-gray-800">{{ $book->publisher }}</span> ({{ $book->year }})</p>
                    <p class="text-sm text-gray-600">ISBN: <span class="font-mono text-gray-800">{{ $book->isbn }}</span></p>
                    <p class="text-sm text-gray-600">Ketersediaan: 
                        <span class="font-bold {{ $book->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $book->stock > 0 ? $book->stock . ' buku tersedia untuk dipinjam' : 'Stok kosong' }}
                        </span>
                    </p>
                    <div class="p-3 bg-blue-50 border-l-4 border-blue-400 text-xs text-blue-700">
                        Peminjaman buku fisik dilakukan secara langsung di meja sirkulasi petugas perpustakaan.
                    </div>
                    <div class="pt-4 border-t">
                        <h4 class="font-semibold text-sm text-gray-700">Sinopsis:</h4>
                        <p class="text-sm text-gray-600 mt-1 whitespace-pre-line">{{ $book->description ?: 'Tidak ada sinopsis.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
