<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Buku Tamu Industri</title>

    <!-- Tailwind -->

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>

        body {

            font-family: 'Poppins', sans-serif;

            background:
                linear-gradient(
                    135deg,
                    #ffe4ec 0%,
                    #ffd6e7 40%,
                    #fff0f5 100%
                );

            min-height: 100vh;

        }

        .glass {

            background: rgba(255,255,255,0.65);

            backdrop-filter: blur(16px);

            border: 1px solid rgba(255,255,255,0.4);

        }

    </style>

</head>

<body>

<div class="min-h-screen flex">

    <!-- Sidebar -->

    <aside class="w-72 glass shadow-2xl p-8 border-r border-pink-100">

        <div class="mb-12">

            <h1 class="text-4xl font-bold text-pink-500">
                🌸 Buku Tamu
            </h1>

            <p class="text-pink-400 mt-3 leading-relaxed">

                Sistem Informasi
                Kunjungan Industri

            </p>

        </div>

        <!-- Menu -->

        <div class="space-y-4">

            <a href="{{ route('tamu.index') }}"
               class="block bg-pink-100 hover:bg-pink-300 text-pink-700 font-semibold px-6 py-4 rounded-2xl transition duration-300 shadow-sm">

                📋 Dashboard Tamu

            </a>

            <a href="{{ route('tamu.create') }}"
               class="block bg-pink-100 hover:bg-pink-300 text-pink-700 font-semibold px-6 py-4 rounded-2xl transition duration-300 shadow-sm">

                ➕ Tambah Tamu

            </a>

        </div>

        <!-- Footer -->

        <div class="absolute bottom-6 left-8 text-pink-300 text-sm">

            Laravel 12 • UTS Project 🌸

        </div>

    </aside>

    <!-- Content -->

    <main class="flex-1 p-10">

        <!-- Alert -->

        @if(session('success'))

            <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-6 shadow-sm">

                {{ session('success') }}

            </div>

        @endif

        <!-- Content -->

        @yield('content')

    </main>

</div>

</body>

</html>