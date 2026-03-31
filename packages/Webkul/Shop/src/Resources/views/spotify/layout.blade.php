<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ core()->getCurrentLocale()?->direction ?? 'ltr' }}">
<head>
    <title>{{ $title ?? 'Spotify Store' }}</title>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="base-url" content="{{ url()->to('/') }}">

    @bagistoVite(['src/Resources/assets/css/app.css', 'src/Resources/assets/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #000000;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
        }
        .spotify-bg-main { background-color: #121212; }
        .spotify-bg-card { background-color: #181818; }
        .spotify-bg-card-hover:hover { background-color: #282828; }
        .spotify-green { color: #1DB954; }
        .spotify-bg-green { background-color: #1DB954; }

        .sidebar {
            width: 240px;
            background-color: #000000;
            height: calc(100vh - 90px);
        }
        .main-content {
            height: calc(100vh - 90px);
            overflow-y: auto;
            border-radius: 8px;
            background: linear-gradient(to bottom, #222222 0%, #121212 100%);
        }
        .now-playing-bar {
            height: 90px;
            background-color: #000000;
            border-top: 1px solid #282828;
        }

        /* Custom scrollbar */
        .main-content::-webkit-scrollbar {
            width: 12px;
        }
        .main-content::-webkit-scrollbar-track {
            background: transparent;
        }
        .main-content::-webkit-scrollbar-thumb {
            background: #5a5a5a;
        }
        .main-content::-webkit-scrollbar-thumb:hover {
            background: #888;
        }
    </style>
    @stack('styles')
</head>

<body class="overflow-hidden">
    <div id="app" class="flex flex-col h-screen">
        <div class="flex flex-1 overflow-hidden p-2 gap-2">
            <!-- Sidebar -->
            <aside class="sidebar hidden lg:flex flex-col gap-2 shrink-0">
                <div class="spotify-bg-main rounded-lg p-4 flex flex-col gap-4">
                    <a href="{{ route('shop.spotify.index') }}" class="flex items-center gap-4 text-gray-400 hover:text-white transition-colors">
                        <span class="icon-heart text-2xl"></span>
                        <span class="font-bold">Home</span>
                    </a>
                    <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-gray-400 hover:text-white transition-colors">
                        <span class="icon-search text-2xl"></span>
                        <span class="font-bold">Search</span>
                    </a>
                </div>

                <div class="spotify-bg-main rounded-lg p-4 flex-1 flex flex-col gap-4 overflow-hidden">
                    <div class="flex items-center justify-between text-gray-400">
                        <div class="flex items-center gap-2 hover:text-white cursor-pointer transition-colors">
                            <span class="icon-listing text-2xl"></span>
                            <span class="font-bold">Your Library</span>
                        </div>
                        <span class="icon-plus hover:bg-zinc-800 p-1 rounded-full cursor-pointer transition-colors"></span>
                    </div>

                    <div class="flex flex-col gap-2 overflow-y-auto pr-2">
                        @foreach($topCategories as $category)
                            <a href="{{ $category->url }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-zinc-800 transition-colors group">
                                <div class="w-12 h-12 bg-zinc-800 rounded shrink-0 flex items-center justify-center overflow-hidden">
                                    @if($category->logo_url)
                                        <img src="{{ $category->logo_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="icon-product text-xl text-gray-500"></span>
                                    @endif
                                </div>
                                <div class="flex flex-col overflow-hidden">
                                    <span class="font-medium text-white truncate">{{ $category->name }}</span>
                                    <span class="text-sm text-gray-400">Category</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="main-content flex-1 relative flex flex-col">
                <!-- Top Bar -->
                <header class="sticky top-0 z-20 flex items-center justify-between p-4 bg-transparent">
                    <div class="flex items-center gap-2">
                        <button class="bg-black/40 rounded-full w-8 h-8 flex items-center justify-center text-gray-400 hover:text-white transition-colors">
                            <span class="icon-arrow-left"></span>
                        </button>
                        <button class="bg-black/40 rounded-full w-8 h-8 flex items-center justify-center text-gray-400 hover:text-white transition-colors">
                            <span class="icon-arrow-right"></span>
                        </button>
                    </div>

                    <div class="flex items-center gap-4">
                        <a href="{{ route('shop.customer.session.create') }}" class="text-gray-400 hover:text-white font-bold px-4 transition-colors">Sign up</a>
                        <a href="{{ route('shop.customer.session.create') }}" class="bg-white text-black font-bold py-3 px-8 rounded-full hover:scale-105 transition-transform">Log in</a>
                    </div>
                </header>

                <div class="p-6">
                    {{ $slot }}
                </div>
            </main>
        </div>

        <!-- Now Playing Bar (Footer) -->
        <footer class="now-playing-bar shrink-0 flex items-center justify-between px-4 gap-4">
            <!-- Product Info -->
            <div class="flex items-center gap-4 w-[30%] min-w-[180px]">
                <div class="w-14 h-14 bg-zinc-800 rounded overflow-hidden shrink-0">
                    <img src="{{ bagisto_asset('images/logo.svg') }}" alt="Default" class="w-full h-full object-contain p-2">
                </div>
                <div class="flex flex-col overflow-hidden">
                    <span class="text-sm font-bold text-white hover:underline cursor-pointer truncate">Welcome to Spotify Store</span>
                    <span class="text-xs text-gray-400 hover:text-white hover:underline cursor-pointer truncate">Explore our collections</span>
                </div>
                <span class="icon-heart text-gray-400 hover:text-white cursor-pointer transition-colors ml-2"></span>
            </div>

            <!-- Controls -->
            <div class="flex flex-col items-center gap-2 max-w-[40%] flex-1">
                <div class="flex items-center gap-6">
                    <span class="icon-sort text-gray-400 hover:text-white cursor-pointer transition-colors"></span>
                    <span class="icon-arrow-left-stylish text-2xl text-gray-400 hover:text-white cursor-pointer transition-colors"></span>
                    <button class="bg-white text-black rounded-full w-8 h-8 flex items-center justify-center hover:scale-105 transition-transform">
                        <span class="icon-plus text-xl"></span>
                    </button>
                    <span class="icon-arrow-right-stylish text-2xl text-gray-400 hover:text-white cursor-pointer transition-colors"></span>
                    <span class="icon-double-arrow text-gray-400 hover:text-white cursor-pointer transition-colors"></span>
                </div>
                <div class="flex items-center gap-2 w-full max-w-[500px]">
                    <span class="text-[10px] text-gray-400">0:00</span>
                    <div class="h-1 flex-1 bg-zinc-600 rounded-full group cursor-pointer relative">
                        <div class="absolute inset-0 bg-white group-hover:bg-spotify-green rounded-full w-[10%]"></div>
                    </div>
                    <span class="text-[10px] text-gray-400">10:00</span>
                </div>
            </div>

            <!-- Volume/Other -->
            <div class="flex items-center justify-end gap-3 w-[30%] min-w-[180px]">
                <span class="icon-listing text-gray-400 hover:text-white cursor-pointer transition-colors"></span>
                <span class="icon-support text-gray-400 hover:text-white cursor-pointer transition-colors"></span>
                <div class="flex items-center gap-2 w-24">
                    <span class="icon-compare text-gray-400 hover:text-white cursor-pointer transition-colors"></span>
                    <div class="h-1 flex-1 bg-zinc-600 rounded-full group cursor-pointer relative">
                        <div class="absolute inset-0 bg-white group-hover:bg-spotify-green rounded-full w-1/2"></div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
    <script>
        window.addEventListener("load", function (event) {
            if (typeof app !== 'undefined') {
                app.mount("#app");
            }
        });
    </script>
</body>
</html>
