<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | {{ setting('site_name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/Logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="h-full bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-50">

    <div class="min-h-screen flex items-center justify-center p-4 py-12">
        <div class="w-full max-w-[450px] space-y-6">

            <div class="flex flex-col space-y-2 text-center">
                <div class="mx-auto h-10 w-12 rounded-lg flex items-center justify-center mb-2">
                    <img class="w-full h-full object-cover" src="{{ asset('assets/Logo.png') }}" alt="">
                </div>
                <h1 class="text-2xl font-semibold tracking-tight">
                    Buat akun baru
                </h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    Lengkapi data di bawah untuk mendaftar
                </p>
            </div>

            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm rounded-xl p-6">
                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div class="space-y-2">
                        <label for="name" class="text-sm font-medium leading-none">
                            Nama Lengkap
                        </label>
                        <input type="text" id="name" name="name" placeholder="John Doe" required
                            class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm ring-offset-white placeholder:text-zinc-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-zinc-950 focus-visible:ring-offset-2 dark:border-zinc-800 dark:bg-zinc-950 dark:ring-offset-zinc-950 dark:placeholder:text-zinc-400 dark:focus-visible:ring-zinc-300">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="email" class="text-sm font-medium leading-none">
                                Email
                            </label>
                            <input type="email" id="email" name="email" placeholder="nama@example.com" required
                                class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm ring-offset-white placeholder:text-zinc-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-zinc-950 focus-visible:ring-offset-2 dark:border-zinc-800 dark:bg-zinc-950 dark:ring-offset-zinc-950 dark:placeholder:text-zinc-400 dark:focus-visible:ring-zinc-300">
                        </div>

                        <div class="space-y-2">
                            <label for="phone" class="text-sm font-medium leading-none">
                                Nomor Telepon
                            </label>
                            <input type="tel" id="phone" name="phone" placeholder="08123456789" required
                                class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm ring-offset-white placeholder:text-zinc-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-zinc-950 focus-visible:ring-offset-2 dark:border-zinc-800 dark:bg-zinc-950 dark:ring-offset-zinc-950 dark:placeholder:text-zinc-400 dark:focus-visible:ring-zinc-300">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="text-sm font-medium leading-none">
                            Password
                        </label>
                        <input type="password" id="password" name="password" placeholder="••••••••" required
                            class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm ring-offset-white placeholder:text-zinc-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-zinc-950 focus-visible:ring-offset-2 dark:border-zinc-800 dark:bg-zinc-950 dark:ring-offset-zinc-950 dark:placeholder:text-zinc-400 dark:focus-visible:ring-zinc-300">
                    </div>

                    <div class="space-y-2">
                        <label for="password_confirmation" class="text-sm font-medium leading-none">
                            Konfirmasi Password
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="••••••••" required
                            class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm ring-offset-white placeholder:text-zinc-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-zinc-950 focus-visible:ring-offset-2 dark:border-zinc-800 dark:bg-zinc-950 dark:ring-offset-zinc-950 dark:placeholder:text-zinc-400 dark:focus-visible:ring-zinc-300">
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-white transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-zinc-950 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-zinc-900 text-zinc-50 hover:bg-zinc-900/90 h-10 px-4 py-2 w-full dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-50/90 active:scale-[0.98]">
                            Daftar Akun Sekarang
                        </button>
                    </div>
                </form>
            </div>

            <p class="text-center text-sm text-zinc-500 dark:text-zinc-400">
                Sudah punya akun?
                <a href="{{ route('login') }}"
                    class="underline underline-offset-4 hover:text-zinc-900 dark:hover:text-zinc-50 font-medium transition-colors">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>

</body>

</html>
