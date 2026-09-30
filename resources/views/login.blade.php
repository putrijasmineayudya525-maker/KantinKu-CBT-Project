<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KantinKu - Login</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen text-gray-800">

    <!-- NAVBAR HEADER -->
    <nav class="bg-white border-b border-gray-100 py-4 px-8 flex justify-between items-center">
        <div class="flex items-center space-x-2">
            <span class="text-2xl font-bold text-amber-500">🍴 KantinKu</span>
        </div>
        <div class="flex space-x-8 text-sm font-semibold text-gray-500">
            <a href="/" class="hover:text-amber-500 transition">Home</a>
            <a href="/login" class="text-gray-900 border-b-2 border-amber-500 pb-1">Login</a>
            <a href="/register" class="hover:text-amber-500 transition">Register</a>
        </div>
    </nav>

    <!-- CONTENT WRAPPER -->
    <div class="max-w-xl mx-auto px-4 py-8 relative">

        <!-- Tombol Kembali ke Home -->
        <a href="/"
            class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-800 mb-6 transition">
            ← Kembali ke home
        </a>

        <!-- CARD FORM LOGIN -->
        <div class="bg-white rounded-3xl p-8 shadow-sm border border-cyan-100 space-y-6">

            <div class="text-center space-y-1">
                <h1 class="text-2xl font-bold text-gray-900">Masuk Akun</h1>
                <p class="text-xs text-gray-400">Masukkan akun kamu untuk melanjutkan</p>
            </div>

            <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
    @csrf
    
    <!-- Input form login milikmu -->

                <!-- Username / Email -->
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-gray-800">Username atau Email</label>
                    <input type="text" name="login" placeholder="Masukkan username atau email"
                        class="w-full px-4 py-2.5 bg-gray-100 rounded-xl text-sm border border-gray-200 focus:outline-none focus:ring-2 focus:ring-amber-400 transition placeholder-gray-400">
                </div>

                <!-- Password -->
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-gray-800">Password</label>
                    <div class="relative">
                        <input type="password" id="passwordInput" name="password" placeholder="Masukkan password"
                            class="w-full px-4 py-2.5 bg-gray-100 rounded-xl text-sm border border-gray-200 focus:outline-none focus:ring-2 focus:ring-amber-400 transition placeholder-gray-400 pr-10">
                        <button type="button" onclick="togglePassword()"
                            class="absolute right-3 top-2.5 text-gray-500 hover:text-gray-700">
                            👁️
                        </button>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="pt-4">
                    <button type="submit"
                        class="w-full py-3 bg-amber-400 hover:bg-amber-500 text-gray-900 font-bold rounded-2xl shadow transition transform active:scale-[0.99]">
                        Masuk
                    </button>
                </div>

                <!-- Link Register -->
                <div class="text-center pt-2">
                    <p class="text-xs font-bold text-gray-800">
                        Belum punya akun? <a href="/register" class="text-blue-500 hover:underline">Daftar di sini</a>
                    </p>
                </div>

            </form>

        </div>

    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>

</html>
