@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('heading', 'Pengaturan Website')
@section('subheading', 'Kelola konfigurasi website berdasarkan grup setting.')

@section('content')
@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-red-600 dark:text-red-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
            <p class="text-red-700 dark:text-red-300">Ada kesalahan dalam pengisian form.</p>
        </div>
        <ul class="mt-2 ml-7 text-sm text-red-600 dark:text-red-400 list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
    <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg flex items-center">
        <svg class="w-5 h-5 text-green-600 dark:text-green-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
        </svg>
        <p class="text-green-700 dark:text-green-300">{{ session('success') }}</p>
    </div>
@endif

<form action="{{ route('admin.pengaturan.update') }}" method="POST" class="space-y-6">
    @csrf

    @forelse ($settings as $group => $items)
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm overflow-hidden">
            <!-- Header Group -->
            <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                <h3 class="text-lg font-semibold capitalize text-gray-900 dark:text-white">
                    @switch($group)
                        @case('hero')
                            <span>🎨 Hero Section</span>
                        @break
                        @case('contact')
                            <span>📞 Kontak</span>
                        @break
                        @case('social')
                            <span>📱 Media Sosial</span>
                        @break
                        @case('general')
                            <span>⚙️ Umum</span>
                        @break
                        @default
                            {{ $group }}
                    @endswitch
                </h3>
            </div>

            <!-- Form Fields -->
            <div class="p-6 space-y-5">
                @foreach ($items as $item)
                    <div>
                        <label for="settings_{{ $item->key }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ $item->label ?? $item->key }}
                        </label>

                        @if ($item->type === 'textarea')
                            <textarea
                                id="settings_{{ $item->key }}"
                                name="settings[{{ $item->key }}]"
                                rows="4"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Masukkan {{ strtolower($item->label ?? $item->key) }}"
                            >{{ old('settings.' . $item->key, $item->value) }}</textarea>
                        @elseif ($item->type === 'image')
                            <div class="space-y-3">
                                <input
                                    type="file"
                                    id="settings_{{ $item->key }}"
                                    name="settings[{{ $item->key }}]"
                                    accept="image/*"
                                    class="block w-full text-sm text-gray-500 dark:text-gray-400
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-50 dark:file:bg-blue-900/30
                                    file:text-blue-700 dark:file:text-blue-400
                                    hover:file:bg-blue-100 dark:hover:file:bg-blue-900/50"
                                />
                                @if ($item->value)
                                    <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-700/50 p-3 rounded-md">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">📎 {{ basename($item->value) }}</span>
                                        <span class="text-xs text-gray-500">Saat ini: {{ $item->value }}</span>
                                    </div>
                                @endif
                                <p class="text-xs text-gray-500 dark:text-gray-400">Format: JPG, PNG (Max 2MB)</p>
                            </div>
                        @elseif ($item->type === 'url')
                            <input
                                type="url"
                                id="settings_{{ $item->key }}"
                                name="settings[{{ $item->key }}]"
                                value="{{ old('settings.' . $item->key, $item->value) }}"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="https://example.com"
                            />
                        @else
                            <input
                                type="text"
                                id="settings_{{ $item->key }}"
                                name="settings[{{ $item->key }}]"
                                value="{{ old('settings.' . $item->key, $item->value) }}"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Masukkan {{ strtolower($item->label ?? $item->key) }}"
                            />
                        @endif

                        @if ($errors->has('settings.' . $item->key))
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                {{ $errors->first('settings.' . $item->key) }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm text-center text-gray-500">
            Belum ada data pengaturan.
        </div>
    @endforelse

    <!-- Submit Button -->
    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.dashboard') }}" class="px-6 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-medium">
            Batal
        </a>
        <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 text-white rounded-lg transition-colors font-medium flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Simpan Pengaturan
        </button>
    </div>
</form>
@endsection
