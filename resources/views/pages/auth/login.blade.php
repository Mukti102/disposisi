<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Digital Letter</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            500: '#001f3f',
                            600: '#00162d',
                            700: '#000d1a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap');

        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f4f6f9;
        }
    </style>
</head>

<body class="bg-[#f4f6f9] antialiased">
    <div class="min-h-screen flex flex-col justify-center items-center px-6 py-12">

        <div class="mb-10">
            <div class="w-24 h-24 bg-white rounded-full shadow-lg flex items-center justify-center">
                <i class="fas fa-envelope-open-text text-4xl text-navy-500"></i>
            </div>
        </div>

        <div class="w-full max-w-md bg-white rounded-lg shadow-xl overflow-hidden border-t-4 border-navy-500">
            <div class="p-8">
                <h2 class="text-2xl font-extrabold text-navy-500 mb-2">Selamat Datang</h2>
                <p class="text-gray-500 text-sm mb-8">Silakan login untuk mengakses sistem persuratan.</p>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none border-r border-gray-200 pr-3">
                                <i
                                    class="fas fa-at text-gray-400 group-focus-within:text-navy-500 transition-colors"></i>
                            </div>
                            <input type="email" name="email" id="email"
                                class="block w-full pl-12 pr-3 py-3 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-navy-500 focus:border-navy-500 sm:text-sm transition-all"
                                placeholder="nama@instansi.com" required autofocus>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-sm font-bold text-gray-700">Password</label>
                            {{-- <a href="#" class="text-xs font-semibold text-navy-500 hover:text-navy-700">Lupa Password?</a> --}}
                        </div>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none border-r border-gray-200 pr-3">
                                <i
                                    class="fas fa-lock text-gray-400 group-focus-within:text-navy-500 transition-colors"></i>
                            </div>
                            <input type="password" name="password" id="password"
                                class="block w-full pl-12 pr-3 py-3 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-navy-500 focus:border-navy-500 sm:text-sm transition-all"
                                placeholder="********" required>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input id="remember-me" name="remember" type="checkbox"
                            class="h-4 w-4 text-navy-500 focus:ring-navy-500 border-gray-300 rounded cursor-pointer">
                        <label for="remember-me"
                            class="ml-2 block text-sm text-gray-700 cursor-pointer select-none">Ingat Saya</label>
                    </div>

                    <div class="mt-8 text-center">
                        <p class="text-sm text-gray-600">Belum punya akun? <a href="{{ route('login') }}"
                                class="text-navy-500 font-bold hover:underline">Register di sini</a></p>
                    </div>

                    <div>
                        <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-lg text-sm font-bold text-white bg-navy-500 hover:bg-navy-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-navy-500 transform active:scale-[0.98] transition-all">
                            Login Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-8 text-center text-gray-500 text-xs">
            <p>Copyright &copy; {{ date('Y') }} <span class="mx-1">•</span> Sistem Persuratan Digital</p>
        </div>
    </div>
</body>

</html>
