@extends('layouts.admin')

@section('title', 'Layanan')
@section('heading', 'Manajemen Layanan')
@section('subheading', 'Kelola daftar layanan yang ditampilkan pada website.')

@section('content')
<div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm">
    <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Layanan</h3>
        <a href="{{ route('admin.layanan.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">Tambah Layanan</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-6 py-3">#</th>
                    <th class="px-6 py-3">Nama Layanan</th>
                    <th class="px-6 py-3">Deskripsi Singkat</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Urutan</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($layanan as $item)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $item->nama_layanan }}</td>
                        <td class="px-6 py-4">{{ $item->deskripsi_singkat }}</td>
                        <td class="px-6 py-4">
                            @if($item->is_active)
                                <span class="px-2.5 py-0.5 text-xs font-medium text-green-800 bg-green-100 rounded dark:bg-green-900 dark:text-green-300">Aktif</span>
                            @else
                                <span class="px-2.5 py-0.5 text-xs font-medium text-red-800 bg-red-100 rounded dark:bg-red-900 dark:text-red-300">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $item->urutan }}</td>
                        <td class="px-6 py-4 flex items-center gap-4">
                            <a href="{{ route('admin.layanan.edit', $item) }}" class="font-medium text-blue-600 hover:underline dark:text-blue-500">Edit</a>
                            <form action="{{ route('admin.layanan.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline dark:text-red-500">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="bg-white dark:bg-gray-800">
                        <td colspan="6" class="px-6 py-6 text-center">Belum ada data layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
