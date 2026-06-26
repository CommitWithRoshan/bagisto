@props(['categories' => []])

<aside
    {{ $attributes->merge(['class' => 'flex flex-col gap-2 w-[280px] h-full p-2 bg-spotify-black']) }}
>
    <!-- Home & Search Section -->
    <div class="bg-spotify-surface rounded-lg p-3 flex flex-col gap-4">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors duration-200 px-3 py-1 font-semibold"
        >
            <span class="icon-heart-fill text-2xl"></span>
            @lang('shop::app.customers.account.home')
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors duration-200 px-3 py-1 font-semibold"
        >
            <span class="icon-search text-2xl"></span>
            @lang('shop::app.components.layouts.header.desktop.bottom.search')
        </a>
    </div>

    <!-- Library/Categories Section -->
    <div class="bg-spotify-surface rounded-lg p-3 flex-1 flex flex-col gap-4 overflow-hidden">
        <div class="flex items-center justify-between px-3">
            <div class="flex items-center gap-4 text-spotify-text-gray font-semibold">
                <span class="icon-listing text-2xl"></span>
                @lang('shop::app.components.layouts.header.desktop.bottom.categories')
            </div>

            <button class="text-spotify-text-gray hover:text-white hover:bg-white/10 rounded-full p-1 transition-all">
                <span class="icon-plus text-xl"></span>
            </button>
        </div>

        <!-- Category List -->
        <div class="flex-1 overflow-y-auto spotify-scroll pr-2">
            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <a
                        href="{{ $category->url }}"
                        class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover group transition-colors"
                    >
                        <div class="w-12 h-12 bg-spotify-card rounded flex items-center justify-center overflow-hidden shrink-0">
                            @if ($category->logo_url)
                                <img src="{{ $category->logo_url }}" class="w-full h-full object-cover" alt="{{ $category->name }}">
                            @else
                                <span class="icon-product text-xl text-spotify-text-gray group-hover:text-white"></span>
                            @endif
                        </div>
                        <div class="flex flex-col overflow-hidden text-ellipsis whitespace-nowrap">
                            <span class="text-white font-medium truncate">{{ $category->name }}</span>
                            <span class="text-spotify-text-gray text-xs">@lang('shop::app.components.layouts.header.desktop.bottom.category')</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</aside>
