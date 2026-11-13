<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Riwayat Peminjaman Saya</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buku</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pinjam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Batas Kembali</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Kembali</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Denda</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($loans as $loan)
                            <tr>
                                <td class="px-6 py-4 font-semibold text-gray-900">{{ $loan->book->title }}</td>
                                <td class="px-6 py-4 text-xs text-gray-600">{{ $loan->loan_date }}</td>
                                <td class="px-6 py-4 text-xs text-gray-600">{{ $loan->due_date }}</td>
                                <td class="px-6 py-4 text-xs text-gray-600">{{ $loan->return_date ?: '-' }}</td>
                                <td class="px-6 py-4">
                                    @if($loan->status === 'dipinjam')
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Dipinjam</span>
                                    @elseif($loan->status === 'dikembalikan')
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Dikembalikan</span>
                                    @else
                                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Terlambat</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs font-mono">
                                    {{ $loan->fine > 0 ? 'Rp ' . number_format($loan->fine, 0, ',', '.') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">Anda belum memiliki riwayat peminjaman buku.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4">{{ $loans->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
