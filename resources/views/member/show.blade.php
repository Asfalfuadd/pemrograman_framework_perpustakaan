<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-900 leading-tight">
                Detail Koleksi
            </h2>
            <a href="{{ route('member.catalog') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-teal-600 hover:underline focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 rounded">
                Kembali ke Katalog
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.314 8.75l-4.882 4.882a.75.75 0 01-1.06 0l-4.882-4.882a.75.75 0 111.06-1.06l3.942 3.942V4a.75.75 0 011.5 0v8.62l3.942-3.942a.75.75 0 111.06 1.06z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm flex flex-col md:flex-row gap-5">
                <div class="w-full md:w-1/3">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" class="w-full rounded-lg object-cover shadow-sm">
                    @else
                        <div class="w-full h-64 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 font-medium">
                            Tidak ada cover
                        </div>
                    @endif
                </div>
                <div class="w-full md:w-2/3 space-y-3">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset bg-teal-50 text-teal-700 ring-teal-600/20">
                        <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M14.934 11.204A3 3 0 0015 11c0-.264-.025-.522-.066-.774M13 20a7 7 0 1114 0v-3c0-1.886-1.528-3.414-3.414-3.414H16.414A3.414 3.414 0 0013 17v3zM14 6a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                        </svg>
                        {{ $book->category->name }}
                    </span>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $book->title }}</h3>
                    <p class="text-sm text-gray-600">Penulis: <span class="font-semibold text-gray-800">{{ $book->author }}</span></p>
                    <p class="text-sm text-gray-600">Penerbit: <span class="font-semibold text-gray-800">{{ $book->publisher }}</span> ({{ $book->year }})</p>
                    <p class="text-sm text-gray-600">ISBN: <span class="font-mono text-gray-800">{{ $book->isbn }}</span></p>
                    <p class="text-sm text-gray-600">Ketersediaan:
                        <span class="inline-flex items-center gap-1 font-bold rounded-full px-2 py-0.5 text-xs
                            {{ $book->stock > 0 ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20' : 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/20' }}">
                            {{ $book->stock > 0 ? $book->stock . ' buku tersedia untuk dipinjam' : 'Stok kosong' }}
                        </span>
                    </p>
                    <div class="p-3 rounded-lg bg-teal-50 border border-teal-200 text-xs text-teal-700 flex items-center gap-2">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                        Peminjaman buku fisik dilakukan secara langsung di meja sirkulasi petugas perpustakaan.
                    </div>
                    <div class="pt-4 border-t border-gray-200">
                        <h4 class="font-semibold text-sm text-gray-700">Sinopsis:</h4>
                        <p class="text-sm text-gray-600 mt-1 whitespace-pre-line">{{ $book->description ?: 'Tidak ada sinopsis.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
