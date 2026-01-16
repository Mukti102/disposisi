<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Digital Letter</title>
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
        }
    </style>
</head>

<body class="bg-[#f4f6f9] antialiased">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-10">

        <div class="mb-8">
            <div
                class="w-20 h-20 bg-white rounded-full shadow-md flex items-center justify-center border border-gray-100">
                <i class="fas fa-user-plus text-3xl text-navy-500"></i>
            </div>
        </div>

        <div class="w-full max-w-2xl bg-white rounded-lg shadow-xl overflow-hidden border-t-4 border-navy-500">
            <div class="p-8">
                <div class="mb-8 text-center sm:text-left">
                    <h2 class="text-2xl font-extrabold text-navy-500">Buat Akun Baru</h2>
                    <p class="text-gray-500 text-sm">Lengkapi formulir di bawah untuk mendaftar ke sistem.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label>
                            <div class="relative group">
                                <div
                                    class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none border-r border-gray-200 pr-3">
                                    <i
                                        class="fas fa-user text-gray-400 group-focus-within:text-navy-500 transition-colors"></i>
                                </div>
                                <input type="text" name="name"
                                    class="block w-full pl-12 pr-3 py-2.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-navy-500 focus:border-navy-500 sm:text-sm"
                                    placeholder="Masukkan nama lengkap" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Email</label>
                            <div class="relative group">
                                <div
                                    class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none border-r border-gray-200 pr-3">
                                    <i
                                        class="fas fa-envelope text-gray-400 group-focus-within:text-navy-500 transition-colors"></i>
                                </div>
                                <input type="email" name="email"
                                    class="block w-full pl-12 pr-3 py-2.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-navy-500 focus:border-navy-500 sm:text-sm"
                                    placeholder="email@instansi.com" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Nomor Telepon</label>
                            <div class="relative group">
                                <div
                                    class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none border-r border-gray-200 pr-3">
                                    <i
                                        class="fas fa-phone text-gray-400 group-focus-within:text-navy-500 transition-colors"></i>
                                </div>
                                <input type="text" name="phone"
                                    class="block w-full pl-12 pr-3 py-2.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-navy-500 focus:border-navy-500 sm:text-sm"
                                    placeholder="0812xxxx" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Password</label>
                            <div class="relative group">
                                <div
                                    class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none border-r border-gray-200 pr-3">
                                    <i
                                        class="fas fa-lock text-gray-400 group-focus-within:text-navy-500 transition-colors"></i>
                                </div>
                                <input type="password" name="password"
                                    class="block w-full pl-12 pr-3 py-2.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-navy-500 focus:border-navy-500 sm:text-sm"
                                    placeholder="********" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Konfirmasi Password</label>
                            <div class="relative group">
                                <div
                                    class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none border-r border-gray-200 pr-3">
                                    <i
                                        class="fas fa-shield-alt text-gray-400 group-focus-within:text-navy-500 transition-colors"></i>
                                </div>
                                <input type="password" name="password_confirmation"
                                    class="block w-full pl-12 pr-3 py-2.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-navy-500 focus:border-navy-500 sm:text-sm"
                                    placeholder="********" required>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-lg text-sm font-bold text-white bg-navy-500 hover:bg-navy-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-navy-500 transition-all transform active:scale-[0.99]">
                            Daftar Sekarang
                        </button>
                    </div>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-600">Sudah punya akun? <a href="{{ route('login') }}"
                            class="text-navy-500 font-bold hover:underline">Masuk di sini</a></p>
                </div>
            </div>
        </div>

        <div class="mt-8 text-center text-gray-400 text-xs">
            <p>Copyright &copy; {{ date('Y') }} <span class="mx-1">•</span> Sistem Persuratan Digital</p>
        </div>
    </div>
</body>

</html>
