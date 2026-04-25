@extends('layouts.admin')

@section('title', 'Harga Paket')
@section('heading', 'Manajemen Harga Paket')
@section('subheading', 'Daftar paket Basic, Pro, dan Bisnis.')

@section('content')
<div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th class="px-6 py-3">#</th>
                <th class="px-6 py-3">Nama Paket</th>
                <th class="px-6 py-3">Harga</th>
                <th class="px-6 py-3">Durasi</th>
                <th class="px-6 py-3">Revisi</th>
                <th class="px-6 py-3">Populer</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($harga as $item)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $item->nama_paket }}</td>
                    <td class="px-6 py-4">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">{{ $item->durasi_pengerjaan }}</td>
                    <td class="px-6 py-4">{{ $item->jumlah_revisi }}x</td>
                    <td class="px-6 py-4">{{ $item->is_populer ? 'Ya' : 'Tidak' }}</td>
                </tr>
            @empty
                <tr class="bg-white dark:bg-gray-800">
                    <td colspan="6" class="px-6 py-6 text-center">Belum ada data harga.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
