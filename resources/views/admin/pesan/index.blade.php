@extends('layouts.admin')

@section('title', 'Pesan Masuk')
@section('heading', 'Pesan Masuk')
@section('subheading', 'Pesan dari pengunjung website.')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700"><p class="text-sm text-gray-500">Total</p><p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $statistik['total'] }}</p></div>
    <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700"><p class="text-sm text-gray-500">Unread</p><p class="text-2xl font-bold text-red-600">{{ $statistik['unread'] }}</p></div>
    <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700"><p class="text-sm text-gray-500">Read</p><p class="text-2xl font-bold text-blue-600">{{ $statistik['read'] }}</p></div>
    <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700"><p class="text-sm text-gray-500">Replied</p><p class="text-2xl font-bold text-green-600">{{ $statistik['replied'] }}</p></div>
</div>

<div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th class="px-6 py-3">Nama</th>
                <th class="px-6 py-3">Email</th>
                <th class="px-6 py-3">WhatsApp</th>
                <th class="px-6 py-3">Pesan</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pesan as $item)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $item->nama_pengirim }}</td>
                    <td class="px-6 py-4">{{ $item->email }}</td>
                    <td class="px-6 py-4">{{ $item->nomor_whatsapp }}</td>
                    <td class="px-6 py-4">{{ $item->pesan }}</td>
                    <td class="px-6 py-4">{{ ucfirst($item->status) }}</td>
                    <td class="px-6 py-4">{{ $item->created_at?->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr class="bg-white dark:bg-gray-800">
                    <td colspan="6" class="px-6 py-6 text-center">Belum ada pesan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $pesan->links() }}</div>
@endsection
