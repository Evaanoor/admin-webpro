@extends('layouts.admin')

@section('title', 'Testimoni')
@section('heading', 'Manajemen Testimoni')
@section('subheading', 'Daftar feedback dari klien.')

@section('content')
<div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th class="px-6 py-3">#</th>
                <th class="px-6 py-3">Nama Klien</th>
                <th class="px-6 py-3">Jabatan/Perusahaan</th>
                <th class="px-6 py-3">Rating</th>
                <th class="px-6 py-3">Isi Testimoni</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($testimoni as $item)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $item->nama_klien }}</td>
                    <td class="px-6 py-4">{{ $item->jabatan_perusahaan }}</td>
                    <td class="px-6 py-4">{{ $item->rating }}/5</td>
                    <td class="px-6 py-4">{{ $item->isi_testimoni }}</td>
                </tr>
            @empty
                <tr class="bg-white dark:bg-gray-800">
                    <td colspan="5" class="px-6 py-6 text-center">Belum ada data testimoni.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
