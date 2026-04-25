<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | {{ config('app.name', 'WebPro') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-blue-50 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950 font-sans">
    <div class="min-h-screen flex items-center justify-center px-4 py-6 sm:py-10">
        <div class="w-full flex justify-center">
            <div class="w-full max-w-md sm:max-w-md bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-800 p-5 sm:p-6 mx-auto">
                <div class="mb-6 sm:mb-8 text-center">
                    <div class="inline-flex items-center justify-center gap-3 mb-4">
                        <div class="h-11 w-11 rounded-2xl bg-blue-600 flex items-center justify-center text-white font-bold text-xl">W</div>
                        <div>
                            <p class="text-lg font-semibold text-gray-900 dark:text-white">WebPro Admin</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Silakan login untuk melanjutkan</p>
                        </div>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Login ke dashboard</h2>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Gunakan akun admin yang sudah tersedia di database.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-900/20 dark:text-red-300">
                        <ul class="list-disc ml-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="text-left">
                        <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            placeholder="admin@webpro.co.id"
                            required
                            autofocus
                        >
                    </div>

                    <div class="text-left">
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            placeholder="Password"
                            required
                        >
                    </div>

                    <div class="flex items-center justify-between gap-3 text-left">
                        <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            Ingat saya
                        </label>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-blue-600 px-5 py-3 text-white font-semibold hover:bg-blue-700 transition-colors focus:outline-none focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-900">
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="mt-6 sm:mt-8 rounded-2xl bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 p-4 text-xs sm:text-sm text-gray-600 dark:text-gray-300">
                    <p class="font-medium text-gray-900 dark:text-white mb-1">Akun default</p>
                    <p>Email: <span class="font-semibold">admin@webpro.co.id</span></p>
                    <p>Password: <span class="font-semibold">password</span></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
