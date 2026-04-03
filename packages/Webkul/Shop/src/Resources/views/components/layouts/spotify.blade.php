@props([
    'title' => 'Spotify Ecommerce',
])

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-black">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>

    @bagistoVite(['src/Resources/assets/css/app.css', 'src/Resources/assets/js/app.js'])

    <style>
        body {
            background-color: #000000;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
        }
        .spotify-bg-surface { background-color: #121212; }
        .spotify-bg-card { background-color: #181818; }
        .spotify-bg-card-hover { background-color: #282828; }
        .spotify-green { color: #1DB954; }
        .spotify-bg-green { background-color: #1DB954; }
        .spotify-text-secondary { color: #B3B3B3; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 12px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #5a5a5a;
            border-radius: 6px;
            border: 3px solid transparent;
            background-clip: content-box;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #b3b3b3;
            background-clip: content-box;
        }
    </style>
</head>
<body class="h-full overflow-hidden">
    <div id="app" class="flex h-screen p-2 gap-2">
        <!-- Sidebar -->
        <aside class="w-72 flex flex-col gap-2 flex-shrink-0">
            <!-- Navigation -->
            <nav class="spotify-bg-surface rounded-xl p-4 flex flex-col gap-4">
                <a href="#" class="flex items-center gap-4 text-white font-bold hover:text-white transition">
                    <span class="icon-hamburger text-2xl"></span>
                    <span>Home</span>
                </a>
                <a href="#" class="flex items-center gap-4 text-secondary font-bold hover:text-white transition">
                    <span class="icon-search text-2xl"></span>
                    <span>Search</span>
                </a>
            </nav>

            <!-- Library / Stores -->
            <div class="spotify-bg-surface rounded-xl p-2 flex-1 flex flex-col overflow-hidden">
                <div class="px-4 py-2 flex items-center justify-between">
                    <div class="flex items-center gap-2 text-secondary hover:text-white transition cursor-pointer">
                        <span class="icon-listing text-2xl"></span>
                        <span class="font-bold">Your Library</span>
                    </div>
                    <span class="icon-plus text-xl text-secondary hover:text-white transition cursor-pointer"></span>
                </div>

                <div class="flex gap-2 px-2 py-2 overflow-x-auto scrollbar-hide">
                    <span class="bg-[#2a2a2a] text-sm px-3 py-1 rounded-full font-medium whitespace-nowrap">Stores</span>
                    <span class="bg-[#2a2a2a] text-sm px-3 py-1 rounded-full font-medium whitespace-nowrap">Collections</span>
                </div>

                <div class="flex-1 overflow-y-auto mt-2">
                    <!-- Multi-tenant Store Switcher -->
                    @for ($i = 1; $i <= 10; $i++)
                        <div class="flex items-center gap-3 p-2 rounded-lg hover:bg-[#1a1a1a] cursor-pointer group">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-700 to-blue-500 rounded-md flex-shrink-0"></div>
                            <div class="flex-1 overflow-hidden">
                                <div class="font-medium truncate text-white">Merchant Store {{ $i }}</div>
                                <div class="text-xs text-secondary truncate">Store • Bagisto Tenant</div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 spotify-bg-surface rounded-xl flex flex-col overflow-hidden relative">
            <!-- Header -->
            <header class="h-16 flex items-center justify-between px-6 sticky top-0 z-20 bg-[#121212]/80 backdrop-blur-md">
                <div class="flex gap-2">
                    <button class="bg-black/40 rounded-full w-8 h-8 flex items-center justify-center text-secondary hover:text-white transition">
                        <span class="icon-arrow-left text-xl"></span>
                    </button>
                    <button class="bg-black/40 rounded-full w-8 h-8 flex items-center justify-center text-secondary hover:text-white transition">
                        <span class="icon-arrow-right text-xl"></span>
                    </button>
                </div>

                <div class="flex items-center gap-4">
                    <button class="bg-white text-black font-bold px-4 py-1.5 rounded-full text-sm hover:scale-105 transition active:scale-95">Explore Premium</button>
                    <button class="bg-black/40 rounded-full w-8 h-8 flex items-center justify-center text-secondary hover:text-white transition">
                        <span class="icon-users text-xl"></span>
                    </button>
                </div>
            </header>

            <!-- Scrollable Content -->
            <div class="flex-1 overflow-y-auto">
                <div class="p-6">
                    {{ $slot }}
                </div>
            </div>
        </main>

        <!-- Player Bar (Mini Cart / Status) -->
        <div class="fixed bottom-0 left-0 right-0 h-24 bg-black px-4 flex items-center justify-between z-30">
            <div class="flex items-center gap-4 w-1/3">
                <div class="w-14 h-14 bg-gray-800 rounded shadow-lg overflow-hidden">
                    <img src="https://via.placeholder.com/150" alt="Product" class="w-full h-full object-cover">
                </div>
                <div>
                    <div class="text-sm font-medium hover:underline cursor-pointer">Modern Leather Chair</div>
                    <div class="text-xs text-secondary hover:underline cursor-pointer">Luxury Living Store</div>
                </div>
                <span class="icon-heart-1 text-secondary hover:text-white cursor-pointer ml-2"></span>
            </div>

            <div class="flex flex-col items-center gap-2 w-1/3">
                <div class="flex items-center gap-6">
                    <span class="icon-sort text-xl text-secondary hover:text-white cursor-pointer"></span>
                    <span class="icon-arrow-left text-2xl text-secondary hover:text-white cursor-pointer"></span>
                    <div class="bg-white rounded-full w-8 h-8 flex items-center justify-center text-black hover:scale-105 cursor-pointer">
                        <span class="icon-plus text-xl"></span>
                    </div>
                    <span class="icon-arrow-right text-2xl text-secondary hover:text-white cursor-pointer"></span>
                    <span class="icon-double-arrow text-xl text-secondary hover:text-white cursor-pointer"></span>
                </div>
                <div class="w-full max-w-md flex items-center gap-2">
                    <span class="text-[10px] text-secondary">0:00</span>
                    <div class="flex-1 h-1 bg-gray-600 rounded-full relative group cursor-pointer">
                        <div class="absolute top-0 left-0 h-full w-1/3 bg-white group-hover:bg-spotify-bg-green rounded-full"></div>
                    </div>
                    <span class="text-[10px] text-secondary">4:20</span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 w-1/3">
                <span class="icon-eye text-lg text-secondary hover:text-white cursor-pointer"></span>
                <span class="icon-listing text-lg text-secondary hover:text-white cursor-pointer"></span>
                <div class="flex items-center gap-2">
                    <span class="icon-support text-lg text-secondary hover:text-white cursor-pointer"></span>
                    <div class="w-24 h-1 bg-gray-600 rounded-full">
                        <div class="h-full w-2/3 bg-white hover:bg-spotify-bg-green rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
