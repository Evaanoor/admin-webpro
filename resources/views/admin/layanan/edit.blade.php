@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('heading', 'Edit Layanan')
@section('subheading', 'Perbarui data layanan.')

@section('content')
<div class="max-w-3xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm p-6">
    <form action="{{ route('admin.layanan.update', $layanan) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Layanan</label>
            <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ikon</label>
            <input type="text" name="ikon" value="{{ old('ikon', $layanan->ikon) }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Deskripsi Singkat</label>
            <input type="text" name="deskripsi_singkat" value="{{ old('deskripsi_singkat', $layanan->deskripsi_singkat) }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Deskripsi</label>
            <textarea rows="4" name="deskripsi" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
        </div>
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Fitur Layanan (1 baris = 1 fitur)</label>
            <textarea rows="4" name="fitur_layanan" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ old('fitur_layanan', is_array($layanan->fitur_layanan) ? implode("\n", $layanan->fitur_layanan) : '') }}</textarea>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Urutan</label>
                <input type="number" name="urutan" min="1" value="{{ old('urutan', $layanan->urutan) }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>
            <div class="flex items-center pt-8">
                <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $layanan->is_active) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded">
                <label for="is_active" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Aktif</label>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.layanan.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200">Kembali</a>
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">Update</button>
        </div>
    </form>
</div>
@endsection
