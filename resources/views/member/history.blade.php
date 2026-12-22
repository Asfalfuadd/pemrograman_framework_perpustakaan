<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-900 leading-tight">
            Riwayat Peminjaman Saya
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden rounded-lg border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Buku</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Batas Kembali</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Kembali</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Denda</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($loans as $loan)
                            <tr>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $loan->book->title }}</td>
                                <td class="px-6 py-4 text-xs text-gray-600">{{ $loan->loan_date }}</td>
                                <td class="px-6 py-4 text-xs text-gray-600">{{ $loan->due_date }}</td>
                                <td class="px-6 py-4 text-xs text-gray-600">{{ $loan->return_date ?: '-' }}</td>
                                <td class="px-6 py-4">
                                    <x-loan-status :loan="$loan" />
                                </td>
                                <td class="px-6 py-4 text-xs font-mono text-right">
                                    {{ $loan->fine > 0 ? 'Rp ' . number_format($loan->fine, 0, ',', '.') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <x-empty-state
                                :title="'Anda belum memiliki riwayat peminjaman'"
                                :description="Mulai pinjam koleksi buku di katalog perpustakaan."
                                icon="book"
                            >
                                <a href="{{ route('member.catalog') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2">
                                    Lihat Katalog
                                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5 3a2 2 0 00-2 2v4a2 2 0 002 2v4a2 2 0 002-2V7a2 2 0 00-2-2zm10 0a2 2 0 00-2 2v4a2 2 0 002 2v4a2 2 0 002-2V7a2 2 0 00-2-2zM5 9a2 2 0 012-2h4a2 2 0 012 2v4a2 2 0 01-2 2H7a2 2 0 01-2-2V9z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </x-empty-state>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t border-gray-200">{{ $loans->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
