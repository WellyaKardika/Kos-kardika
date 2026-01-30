<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'Kost Baruna Jimbaran - Temukan Kamar Ideal Anda')</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Inter dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Konfigurasi Tailwind untuk warna kustom */
        :root {
            --color-primary: #031927;
            --color-secondary: #ff8800;
            --color-text: #fdfdfd;
        }

        .bg-primary { background-color: var(--color-primary); }
        .text-primary { color: var(--color-primary); }
        .border-primary { border-color: var(--color-primary); }

        .bg-secondary { background-color: var(--color-secondary); }
        .text-secondary { color: var(--color-secondary); }
        .border-secondary { border-color: var(--color-secondary); }

        .text-custom-text { color: var(--color-text); }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--color-primary); /* Background default body */
            color: var(--color-text);
        }

        /* Modal backdrop */
        .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.7);
        }

        /* Scrollbar styling for better aesthetics */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--color-primary);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--color-secondary);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #e07b00;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased">

    <!-- Header -->
    <header class="bg-primary shadow-lg py-4 px-6 md:px-10 sticky top-0 z-50 rounded-b-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-1xl md:text-4xl font-bold text-secondary tracking-tight">
                Kost Baruna Jimbaran
            </h1>
        </div>
    </header>

    <!-- Main Content akan disuntikkan di sini -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-primary py-8 px-4 text-center text-gray-400 border-t border-gray-800 rounded-t-lg">
        <p>&copy; 2025 Kost Baruna Jimbaran.</p>
        <p>Jl. Pusaka 1 No. 1617, Jimbaran, Kuta Selatan, Badung Bali</p>
        <p>Telp: +62 822-3699-9070</p>
    </footer>

    <!-- JavaScript khusus halaman akan disuntikkan di sini -->
    @stack('scripts')
</body>
</html>
