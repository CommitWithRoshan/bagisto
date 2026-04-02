<x-shop::layouts :has-header="false" :has-feature="false" :has-footer="false">
    <div class="flex h-screen bg-black text-white overflow-hidden relative" style="font-family: sans-serif;">
        <!-- Sidebar -->
        <div class="w-64 bg-black flex flex-col p-2 space-y-2 z-20">
            <!-- Navigation -->
            <div class="bg-[#121212] rounded-lg p-4 space-y-4">
                <div class="flex items-center space-x-4 text-gray-400 hover:text-white cursor-pointer transition">
                    <span class="icon-home text-2xl"></span>
                    <span class="font-bold">Home</span>
                </div>
                <div class="flex items-center space-x-4 text-gray-400 hover:text-white cursor-pointer transition">
                    <span class="icon-search text-2xl"></span>
                    <span class="font-bold">Search</span>
                </div>
            </div>

            <!-- Library -->
            <div class="bg-[#121212] rounded-lg flex-1 flex flex-col overflow-hidden">
                <div class="p-4 flex items-center justify-between text-gray-400">
                    <div class="flex items-center space-x-2 hover:text-white cursor-pointer transition">
                        <span class="icon-listing text-2xl"></span>
                        <span class="font-bold">Your Library</span>
                    </div>
                    <span class="icon-plus hover:text-white cursor-pointer p-1"></span>
                </div>

                <div class="flex-1 overflow-y-auto px-2 space-y-2 custom-scrollbar">
                    @forelse ($categories as $category)
                        <div class="flex items-center p-2 space-x-3 hover:bg-[#1a1a1a] rounded-md cursor-pointer group">
                            <div class="w-12 h-12 bg-[#282828] rounded flex items-center justify-center overflow-hidden">
                                @if ($category->image_url)
                                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="object-cover w-full h-full">
                                @else
                                    <span class="icon-product text-2xl text-gray-500"></span>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium truncate">{{ $category->name }}</p>
                                <p class="text-xs text-gray-400">Category</p>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-gray-500 text-sm italic">
                            No categories found. Add some in the admin panel.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col bg-[#121212] m-2 ml-0 rounded-lg overflow-hidden relative z-10">
            <!-- Header -->
            <header class="absolute top-0 w-full p-4 flex justify-between items-center z-30 bg-transparent transition-colors duration-300">
                <div class="flex space-x-2">
                    <button class="bg-black/40 rounded-full w-8 h-8 flex items-center justify-center"><span class="icon-arrow-left"></span></button>
                    <button class="bg-black/40 rounded-full w-8 h-8 flex items-center justify-center"><span class="icon-arrow-right"></span></button>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="bg-white text-black font-bold py-2 px-4 rounded-full text-sm hover:scale-105 transition">Explore Premium</button>
                    <div class="bg-black/40 rounded-full w-8 h-8 flex items-center justify-center cursor-pointer">
                        <span class="icon-users text-xl"></span>
                    </div>
                </div>
            </header>

            <!-- Scrollable Content -->
            <div class="flex-1 overflow-y-auto custom-scrollbar">
                <!-- Hero Gradient -->
                <div class="h-80 bg-gradient-to-b from-[#444] to-[#121212] p-6 flex items-end">
                    <div class="flex items-end space-x-6">
                         <div class="w-52 h-52 bg-gradient-to-br from-[#1ed760] to-[#1db954] shadow-2xl flex items-center justify-center rounded-sm">
                            <span class="icon-cart text-8xl text-white"></span>
                         </div>
                         <div>
                            <p class="text-sm font-bold uppercase">Playlist</p>
                            <h1 class="text-8xl font-black mt-2 mb-6">Ecommerce</h1>
                            <div class="flex items-center space-x-2 text-sm font-bold">
                                <span class="hover:underline cursor-pointer text-white">Bagisto</span>
                                <span class="text-gray-300">• {{ $categories->count() }} Categories</span>
                            </div>
                         </div>
                    </div>
                </div>

                <!-- Products/Playlists -->
                <div class="p-6 space-y-8 bg-gradient-to-b from-[#1a1a1a] to-[#121212]">
                    <div class="flex items-center space-x-8 mb-8">
                        <button class="w-14 h-14 bg-[#1ed760] rounded-full flex items-center justify-center shadow-xl hover:scale-105 transition">
                            <span class="icon-grid-view-fill text-black text-2xl"></span>
                        </button>
                        <span class="icon-heart text-3xl text-gray-400 hover:text-white cursor-pointer"></span>
                        <span class="icon-more text-3xl text-gray-400 hover:text-white cursor-pointer"></span>
                    </div>

                    @forelse ($categories as $category)
                        <section>
                            <div class="flex justify-between items-end mb-4">
                                <h2 class="text-2xl font-bold hover:underline cursor-pointer">{{ $category->name }}</h2>
                                <span class="text-sm font-bold text-gray-400 hover:underline cursor-pointer">Show all</span>
                            </div>
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                                @foreach (range(1, 5) as $i)
                                    <div class="bg-[#181818] p-4 rounded-lg hover:bg-[#282828] transition duration-300 cursor-pointer group shadow-lg">
                                        <div class="relative mb-4">
                                            <div class="aspect-square bg-[#333] rounded shadow-2xl flex items-center justify-center overflow-hidden">
                                                @if($category->image_url)
                                                    <img src="{{ $category->image_url }}" class="w-full h-full object-cover">
                                                @else
                                                    <span class="icon-product text-4xl text-gray-500"></span>
                                                @endif
                                            </div>
                                            <button class="absolute bottom-2 right-2 w-12 h-12 bg-[#1ed760] rounded-full flex items-center justify-center shadow-xl opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition duration-300">
                                                <span class="icon-listing-fill text-black text-xl"></span>
                                            </button>
                                        </div>
                                        <h3 class="font-bold truncate">Product {{ $i }}</h3>
                                        <p class="text-sm text-gray-400 line-clamp-2">Featured in {{ $category->name }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @empty
                         <section class="flex flex-col items-center justify-center h-64 text-gray-500">
                            <span class="icon-product text-6xl mb-4"></span>
                            <p class="text-xl">Your store is empty.</p>
                            <p class="text-sm mt-2">Go to the admin panel to add products and categories.</p>
                         </section>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Player Bar -->
        <div class="fixed bottom-0 w-full bg-black h-24 flex items-center px-4 justify-between z-40 border-t border-[#282828]">
            <!-- Currently Playing -->
            <div class="flex items-center w-1/3">
                <div class="w-14 h-14 bg-[#333] rounded mr-4 flex items-center justify-center">
                    <span class="icon-product text-2xl text-gray-500"></span>
                </div>
                <div>
                    <p class="text-sm font-medium hover:underline cursor-pointer text-white">Select a Product</p>
                    <p class="text-xs text-gray-400 hover:underline cursor-pointer">Artist / Category</p>
                </div>
                <span class="icon-heart ml-4 text-gray-400 hover:text-white cursor-pointer"></span>
            </div>

            <!-- Controls -->
            <div class="flex flex-col items-center w-1/3 space-y-2">
                <div class="flex items-center space-x-6 text-gray-400">
                    <span class="icon-filter-fill hover:text-white cursor-pointer"></span>
                    <span class="icon-arrow-left text-2xl hover:text-white cursor-pointer"></span>
                    <div class="bg-white rounded-full p-2 flex items-center justify-center hover:scale-105 transition cursor-pointer">
                        <span class="icon-grid-view-fill text-black text-2xl"></span>
                    </div>
                    <span class="icon-arrow-right text-2xl hover:text-white cursor-pointer"></span>
                    <span class="icon-sort hover:text-white cursor-pointer"></span>
                </div>
                <div class="w-full flex items-center space-x-2 text-xs text-gray-400">
                    <span>0:00</span>
                    <div class="flex-1 h-1 bg-[#4d4d4d] rounded-full group cursor-pointer relative">
                        <div class="w-1/3 h-full bg-white rounded-full group-hover:bg-[#1ed760]"></div>
                        <div class="absolute w-3 h-3 bg-white rounded-full -top-1 left-1/3 opacity-0 group-hover:opacity-100 shadow-lg"></div>
                    </div>
                    <span>3:45</span>
                </div>
            </div>

            <!-- Volume/Extra -->
            <div class="flex items-center justify-end w-1/3 space-x-3 text-gray-400">
                <span class="icon-listing hover:text-white cursor-pointer"></span>
                <span class="icon-support hover:text-white cursor-pointer"></span>
                <span class="icon-location hover:text-white cursor-pointer"></span>
                <div class="flex items-center space-x-2 w-32">
                    <span class="icon-support"></span>
                    <div class="flex-1 h-1 bg-[#4d4d4d] rounded-full group cursor-pointer relative">
                        <div class="w-2/3 h-full bg-white rounded-full group-hover:bg-[#1ed760]"></div>
                        <div class="absolute w-3 h-3 bg-white rounded-full -top-1 left-2/3 opacity-0 group-hover:opacity-100 shadow-lg"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 12px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #5a5a5a;
            border-radius: 6px;
            border: 3px solid transparent;
            background-clip: content-box;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #888;
            background-clip: content-box;
        }
        #main {
            background-color: black !important;
        }
    </style>
</x-shop::layouts>
