<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Statistik Admin
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-xs uppercase text-gray-500 font-semibold">Total Judul Buku</p>
                    <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $totalBooks }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-xs uppercase text-gray-500 font-semibold">Total Stok Fisik</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalStock }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-xs uppercase text-gray-500 font-semibold">Total Anggota</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $totalMembers }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-xs uppercase text-gray-500 font-semibold">Pinjaman Aktif</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $activeLoans }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-xs uppercase text-gray-500 font-semibold">Terlambat</p>
                    <p class="text-3xl font-bold text-red-600 mt-2">{{ $overdueLoans }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
