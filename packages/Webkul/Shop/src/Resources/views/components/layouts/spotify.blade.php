<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ core()->getCurrentLocale()->direction }}">
<head>
    <title>{{ $title ?? 'Spotify E-commerce' }}</title>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="base-url" content="{{ url()->to('/') }}">

    @bagistoVite(['src/Resources/assets/css/app.css', 'src/Resources/assets/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" />

    <style>
        body {
            background-color: #000;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
        }
        .spotify-layout {
            display: grid;
            grid-template-areas:
                "sidebar main"
                "footer footer";
            grid-template-columns: 240px 1fr;
            grid-template-rows: 1fr 90px;
            height: 100vh;
        }
        .sidebar {
            grid-area: sidebar;
            background-color: #000;
            padding: 24px 12px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .main-content {
            grid-area: main;
            background: linear-gradient(to bottom, #121212, #121212);
            overflow-y: auto;
            padding: 24px 32px;
            border-radius: 8px;
            margin: 8px 8px 0 0;
        }
        .now-playing-bar {
            grid-area: footer;
            background-color: #000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
        }
        .nav-link {
            color: #b3b3b3;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 8px 12px;
            transition: color 0.2s;
        }
        .nav-link:hover {
            color: #fff;
        }
        .nav-link.active {
            color: #fff;
        }
        .card {
            background: #181818;
            padding: 16px;
            border-radius: 8px;
            transition: background 0.3s;
            cursor: pointer;
        }
        .card:hover {
            background: #282828;
        }
        .card img {
            width: 100%;
            aspect-ratio: 1;
            object-fit: cover;
            border-radius: 4px;
            margin-bottom: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,.5);
        }
        .card h3 {
            font-size: 16px;
            margin: 0 0 8px 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .card p {
            font-size: 14px;
            color: #b3b3b3;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        ::-webkit-scrollbar {
            width: 12px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.3);
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,.5);
        }
    </style>
</head>
<body>
    <div id="app" class="spotify-layout">
        <aside class="sidebar">
            <div class="logo mb-4 px-3">
                <a href="{{ route('shop.home.index') }}">
                    <img src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}" alt="Bagisto" width="131" height="29">
                </a>
            </div>

            <nav>
                <a href="#" class="nav-link active">
                    <span class="icon-grid-view"></span>
                    Home
                </a>
                <a href="#" class="nav-link">
                    <span class="icon-search"></span>
                    Search
                </a>
            </nav>

            <div class="library mt-4 flex-1 flex flex-col gap-4">
                <div class="px-3 flex justify-between items-center text-[#b3b3b3]">
                    <span class="font-bold flex items-center gap-3">
                        <span class="icon-listing"></span>
                        Your Library
                    </span>
                    <span class="icon-plus cursor-pointer hover:text-white"></span>
                </div>

                <div class="categories-list overflow-y-auto flex-1 flex flex-col">
                    @foreach($categories as $category)
                        <a href="{{ route('shop.product_or_category.index', $category->url_path) }}" class="nav-link">
                            <img src="{{ $category->image_url ?? 'https://placehold.co/48x48' }}" class="w-12 h-12 rounded" alt="">
                            <div class="flex flex-col">
                                <span class="text-white">{{ $category->name }}</span>
                                <span class="text-sm font-normal">Playlist</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>

        <main class="main-content">
            <header class="flex justify-between items-center mb-8">
                <div class="flex gap-4">
                    <button class="bg-black/40 rounded-full p-2"><span class="icon-arrow-left"></span></button>
                    <button class="bg-black/40 rounded-full p-2"><span class="icon-arrow-right"></span></button>
                </div>
                <div class="flex gap-4 items-center">
                    <button class="bg-white text-black font-bold py-2 px-4 rounded-full">Explore Premium</button>
                    <button class="bg-black text-white font-bold py-2 px-4 rounded-full border border-[#727272]">Install App</button>
                    <div class="bg-black rounded-full p-2 border border-[#727272]"><span class="icon-users"></span></div>
                </div>
            </header>

            {{ $slot }}
        </main>

        <footer class="now-playing-bar">
            <div class="flex items-center gap-4 w-[30%]">
                <img id="current-track-img" src="https://placehold.co/56x56" class="w-14 h-14 rounded shadow-lg" alt="">
                <div>
                    <div id="current-track-name" class="font-semibold text-sm hover:underline cursor-pointer">Select a product</div>
                    <div id="current-track-artist" class="text-xs text-[#b3b3b3] hover:underline cursor-pointer">to preview</div>
                </div>
                <span class="icon-heart text-[#b3b3b3] hover:text-white cursor-pointer ml-2"></span>
            </div>

            <div class="flex flex-col items-center gap-2 w-[40%]">
                <div class="flex items-center gap-6 text-[#b3b3b3]">
                    <span class="icon-compare text-xl hover:text-white cursor-pointer"></span>
                    <span class="icon-arrow-left text-2xl hover:text-white cursor-pointer"></span>
                    <div class="bg-white rounded-full p-2 text-black cursor-pointer transform hover:scale-105">
                        <span class="icon-play text-xl"></span>
                    </div>
                    <span class="icon-arrow-right text-2xl hover:text-white cursor-pointer"></span>
                    <span class="icon-double-arrow text-xl hover:text-white cursor-pointer"></span>
                </div>
                <div class="w-full flex items-center gap-2 text-xs text-[#b3b3b3]">
                    <span>0:00</span>
                    <div class="flex-1 h-1 bg-[#4d4d4d] rounded-full overflow-hidden">
                        <div class="w-0 h-full bg-white hover:bg-[#1db954]"></div>
                    </div>
                    <span>3:45</span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 w-[30%] text-[#b3b3b3]">
                <span class="icon-listing hover:text-white cursor-pointer"></span>
                <span class="icon-support hover:text-white cursor-pointer"></span>
                <div class="flex items-center gap-2 w-32">
                    <span class="icon-volume-up"></span>
                    <div class="flex-1 h-1 bg-[#4d4d4d] rounded-full overflow-hidden">
                        <div class="w-2/3 h-full bg-white hover:bg-[#1db954]"></div>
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

        function playTrack(name, artist, img) {
            document.getElementById('current-track-name').innerText = name;
            document.getElementById('current-track-artist').innerText = artist;
            document.getElementById('current-track-img').src = img;
        }
    </script>
</body>
</html>
