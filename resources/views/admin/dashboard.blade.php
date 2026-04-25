@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Ringkasan cepat data panel admin WebPro.')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
    <div class="p-5 bg-white rounded-lg shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700"><p class="text-sm text-gray-500">Total Layanan</p><h3 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['layanan'] }}</h3></div>
    <div class="p-5 bg-white rounded-lg shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700"><p class="text-sm text-gray-500">Total Portfolio</p><h3 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['portfolio'] }}</h3></div>
    <div class="p-5 bg-white rounded-lg shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700"><p class="text-sm text-gray-500">Total Paket Harga</p><h3 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['harga'] }}</h3></div>
    <div class="p-5 bg-white rounded-lg shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700"><p class="text-sm text-gray-500">Total Testimoni</p><h3 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['testimoni'] }}</h3></div>
    <div class="p-5 bg-white rounded-lg shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700"><p class="text-sm text-gray-500">Total Pesan</p><h3 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['pesan'] }}</h3></div>
    <div class="p-5 bg-white rounded-lg shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700"><p class="text-sm text-gray-500">Pesan Unread</p><h3 class="mt-2 text-2xl font-bold text-red-600">{{ $stats['unread'] }}</h3></div>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
    <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pesan Terbaru</h3>
        <a href="{{ route('admin.pesan') }}" class="text-sm font-medium text-blue-600 hover:underline">Lihat semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Pesan</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanTerbaru as $item)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $item->nama_pengirim }}</td>
                        <td class="px-6 py-4">{{ $item->email }}</td>
                        <td class="px-6 py-4">{{ $item->pesan }}</td>
                        <td class="px-6 py-4">{{ ucfirst($item->status) }}</td>
                        <td class="px-6 py-4">{{ $item->created_at?->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr class="bg-white dark:bg-gray-800">
                        <td colspan="5" class="px-6 py-6 text-center">Belum ada pesan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
