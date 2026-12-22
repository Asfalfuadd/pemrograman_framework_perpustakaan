<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-900 leading-tight">
                Detail Buku
            </h2>
            <a href="{{ route('admin.books.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-teal-600 hover:underline focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 rounded">
                Kembali ke Daftar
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
                            <path fill-rule="evenodd" d="M2.25 4.75A2.75 2.75 0 015 2h4a2.75 2.75 0 012.75 2.75v10.5A2.75 2.75 0 019 18H5a2.75 2.75 0 01-2.75-2.75V4.75zM13.5 2h1.5a2.75 2.75 0 012.75 2.75v10.5A2.75 2.75 0 0115 18h-1.5a2.75 2.75 0 01-2.75-2.75V4.75z" clip-rule="evenodd" />
                        </svg>
                        {{ $book->category->name }}
                    </span>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $book->title }}</h3>
                    <p class="text-sm text-gray-600">Penulis: <span class="font-semibold text-gray-800">{{ $book->author }}</span></p>
                    <p class="text-sm text-gray-600">Penerbit: <span class="font-semibold text-gray-800">{{ $book->publisher }}</span> ({{ $book->year }})</p>
                    <p class="text-sm text-gray-600">ISBN: <span class="font-mono text-gray-800">{{ $book->isbn }}</span></p>
                    <p class="text-sm text-gray-600">Sisa Stok:
                        <span class="font-bold rounded-full px-2 py-0.5 text-xs
                            {{ $book->stock > 0 ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20' : 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/20' }}">
                            {{ $book->stock }} eksemplar
                        </span>
                    </p>
                    <div class="pt-4 border-t border-gray-200">
                        <h4 class="font-semibold text-sm text-gray-700">Sinopsis:</h4>
                        <p class="text-sm text-gray-600 mt-1 whitespace-pre-line">{{ $book->description ?: 'Tidak ada sinopsis.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
