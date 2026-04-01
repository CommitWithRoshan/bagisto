@props([
    'hasHeader'  => true,
    'hasFeature' => true,
    'hasFooter'  => true,
])

<!DOCTYPE html>

<html
    lang="{{ app()->getLocale() }}"
    dir="{{ core()->getCurrentLocale()->direction }}"
    class="dark"
>
    <head>

        {!! view_render_event('bagisto.shop.layout.head.before') !!}

        <title>{{ $title ?? 'Spotify Store' }}</title>

        <meta charset="UTF-8">

        <meta
            http-equiv="X-UA-Compatible"
            content="IE=edge"
        >
        <meta
            http-equiv="content-language"
            content="{{ app()->getLocale() }}"
        >

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1"
        >
        <meta
            name="base-url"
            content="{{ url()->to('/') }}"
        >
        <meta
            name="currency"
            content="{{ core()->getCurrentCurrency()->toJson() }}"
        >
        <meta
            name="generator"
            content="Bagisto"
        >

        @stack('meta')

        <link
            rel="icon"
            sizes="16x16"
            href="{{ core()->getCurrentChannel()->favicon_url ?? bagisto_asset('images/favicon.ico') }}"
        />

        @bagistoVite(['src/Resources/assets/css/app.css', 'src/Resources/assets/js/app.js'])

        <link
            rel="preconnect"
            href="https://fonts.googleapis.com"
            crossorigin
        />

        <link
            rel="preconnect"
            href="https://fonts.gstatic.com"
            crossorigin
        />

        <link
            rel="preload" as="style"
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap"
        />

        <link
            rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap"
        />

        @stack('styles')

        <style>
            body {
                background-color: #000000;
                color: #ffffff;
                font-family: 'Poppins', sans-serif;
            }
            .spotify-sidebar {
                background-color: #000000;
                width: 280px;
            }
            .spotify-main {
                background: linear-gradient(to bottom, #1f1f1f 0%, #121212 100%);
                border-radius: 8px;
                overflow-y: auto;
            }
            .spotify-footer {
                background-color: #000000;
                height: 90px;
            }
            .spotify-card {
                background-color: #181818;
                transition: background-color 0.3s ease;
            }
            .spotify-card:hover {
                background-color: #282828;
            }
            {!! core()->getConfigData('general.content.custom_scripts.custom_css') !!}
        </style>

        @if(core()->getConfigData('general.content.speculation_rules.enabled'))
            <script type="speculationrules">
                @json(core()->getSpeculationRules(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            </script>
        @endif

        {!! view_render_event('bagisto.shop.layout.head.after') !!}

    </head>

    <body class="h-screen overflow-hidden flex flex-col">
        {!! view_render_event('bagisto.shop.layout.body.before') !!}

        <div id="app" class="flex flex-1 overflow-hidden p-2 gap-2">
            <!-- Sidebar -->
            <aside class="spotify-sidebar flex flex-col gap-2 shrink-0">
                <div class="bg-[#121212] rounded-lg p-6 flex flex-col gap-4">
                    <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-gray-400 hover:text-white transition-colors font-bold">
                        <span class="icon-home text-2xl"></span>
                        Home
                    </a>
                    <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-gray-400 hover:text-white transition-colors font-bold">
                        <span class="icon-search text-2xl"></span>
                        Search
                    </a>
                </div>

                <div class="bg-[#121212] rounded-lg p-4 flex-1 flex flex-col gap-4 overflow-hidden">
                    <div class="flex items-center justify-between px-2">
                        <div class="flex items-center gap-4 text-gray-400 font-bold hover:text-white cursor-pointer transition-colors">
                            <span class="icon-listing text-2xl"></span>
                            Your Library
                        </div>
                        <span class="icon-plus text-xl text-gray-400 hover:text-white cursor-pointer"></span>
                    </div>

                    <div class="flex gap-2 px-2 overflow-x-auto scrollbar-hide">
                        <span class="bg-[#2a2a2a] px-3 py-1 rounded-full text-xs font-bold whitespace-nowrap cursor-pointer hover:bg-[#333]">Playlists</span>
                        <span class="bg-[#2a2a2a] px-3 py-1 rounded-full text-xs font-bold whitespace-nowrap cursor-pointer hover:bg-[#333]">Artists</span>
                        <span class="bg-[#2a2a2a] px-3 py-1 rounded-full text-xs font-bold whitespace-nowrap cursor-pointer hover:bg-[#333]">Albums</span>
                    </div>

                    <div class="flex-1 overflow-y-auto journal-scroll">
                        <!-- Placeholder for categories -->
                        @foreach(range(1, 5) as $i)
                        <div class="flex items-center gap-3 p-2 hover:bg-[#1a1a1a] rounded-md cursor-pointer transition-colors group">
                            <div class="w-12 h-12 bg-[#282828] rounded flex items-center justify-center shrink-0">
                                <span class="icon-product text-xl text-gray-400"></span>
                            </div>
                            <div class="overflow-hidden">
                                <div class="text-sm font-semibold truncate">Category {{ $i }}</div>
                                <div class="text-xs text-gray-400 truncate">Store Playlist</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <main id="main" class="spotify-main flex-1 flex flex-col relative journal-scroll">
                <header class="sticky top-0 z-10 flex items-center justify-between p-4 bg-transparent transition-colors duration-300" id="main-header">
                    <div class="flex gap-2">
                        <button class="w-8 h-8 rounded-full bg-black/70 flex items-center justify-center text-white cursor-not-allowed">
                            <span class="icon-arrow-left"></span>
                        </button>
                        <button class="w-8 h-8 rounded-full bg-black/70 flex items-center justify-center text-white cursor-not-allowed">
                            <span class="icon-arrow-right"></span>
                        </button>
                    </div>

                    <div class="flex items-center gap-4">
                        <button class="bg-white text-black px-4 py-1.5 rounded-full text-sm font-bold hover:scale-105 transition-transform">
                            Explore Premium
                        </button>
                        <button class="bg-black/70 text-white px-4 py-1.5 rounded-full text-sm font-bold hover:scale-105 transition-transform flex items-center gap-2">
                            <span class="icon-download"></span>
                            Install App
                        </button>
                        <button class="w-8 h-8 rounded-full bg-black/70 flex items-center justify-center text-white">
                            <span class="icon-users"></span>
                        </button>
                    </div>
                </header>

                <div class="flex-1">
                    {{ $slot }}
                </div>
            </main>
        </div>

        <!-- Player Bar -->
        <footer class="spotify-footer shrink-0 flex items-center justify-between px-4">
            <div class="w-1/3 flex items-center gap-4">
                <div class="w-14 h-14 bg-[#282828] rounded shadow-lg shrink-0"></div>
                <div class="overflow-hidden">
                    <div class="text-sm font-bold truncate">Select a Product</div>
                    <div class="text-xs text-gray-400 truncate text-hover-underline cursor-pointer">Store Collection</div>
                </div>
                <span class="icon-heart text-gray-400 hover:text-white cursor-pointer ml-2"></span>
            </div>

            <div class="w-1/3 flex flex-col items-center gap-2">
                <div class="flex items-center gap-6">
                    <span class="icon-sort text-gray-400 hover:text-white cursor-pointer"></span>
                    <span class="icon-arrow-left-stylish text-gray-400 hover:text-white cursor-pointer text-xl"></span>
                    <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-black cursor-pointer hover:scale-105 transition-transform">
                        <span class="icon-check-box"></span>
                    </div>
                    <span class="icon-arrow-right-stylish text-gray-400 hover:text-white cursor-pointer text-xl"></span>
                    <span class="icon-double-arrow text-gray-400 hover:text-white cursor-pointer"></span>
                </div>
                <div class="w-full max-w-md flex items-center gap-2">
                    <span class="text-[10px] text-gray-400">0:00</span>
                    <div class="flex-1 h-1 bg-[#4d4d4d] rounded-full group cursor-pointer overflow-hidden">
                        <div class="h-full w-0 bg-white group-hover:bg-[#1db954] rounded-full"></div>
                    </div>
                    <span class="text-[10px] text-gray-400">0:00</span>
                </div>
            </div>

            <div class="w-1/3 flex items-center justify-end gap-4">
                <span class="icon-listing text-gray-400 hover:text-white cursor-pointer"></span>
                <span class="icon-cart text-gray-400 hover:text-white cursor-pointer"></span>
                <div class="flex items-center gap-2 w-32">
                    <span class="icon-support text-gray-400"></span>
                    <div class="flex-1 h-1 bg-[#4d4d4d] rounded-full group cursor-pointer overflow-hidden">
                        <div class="h-full w-1/2 bg-white group-hover:bg-[#1db954] rounded-full"></div>
                    </div>
                </div>
            </div>
        </footer>

        {!! view_render_event('bagisto.shop.layout.body.after') !!}

        @stack('scripts')

        <script>
            window.addEventListener("load", function (event) {
                const mainHeader = document.getElementById('main-header');
                const mainArea = document.getElementById('main');

                mainArea.addEventListener('scroll', () => {
                    if (mainArea.scrollTop > 50) {
                        mainHeader.classList.add('bg-[#121212]');
                        mainHeader.classList.remove('bg-transparent');
                    } else {
                        mainHeader.classList.add('bg-transparent');
                        mainHeader.classList.remove('bg-[#121212]');
                    }
                });
            });
        </script>
    </body>
</html>
