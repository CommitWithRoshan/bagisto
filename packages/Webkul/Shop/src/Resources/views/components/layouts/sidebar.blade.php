@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside {{ $attributes->merge(['class' => 'w-[280px] flex-col gap-2 p-2 bg-spotify-black h-full']) }}>
    <!-- Brand Logo -->
    <div class="bg-spotify-surface rounded-lg p-6">
        <a href="{{ route('shop.home.index') }}" class="block w-[130px]">
            <img
                src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                alt="{{ config('app.name') }}"
                class="brightness-0 invert"
            >
        </a>
    </div>

    <!-- Navigation -->
    <div class="bg-spotify-surface rounded-lg p-3 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 px-3 py-2 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12.5 3.247a1 1 0 0 0-1 0L4 7.577V20h4.5v-6a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1v6H20V7.577l-7.5-4.33zm-2-1.732a3 3 0 0 1 3 0l7.5 4.33a2 2 0 0 1 1 1.732V21a1 1 0 0 1-1 1h-6.5a1 1 0 0 1-1-1v-6h-3v6a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V7.577a2 2 0 0 1 1-1.732l7.5-4.33z"/>
            </svg>
            @lang('shop::app.customers.account.home')
        </a>

        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 px-3 py-2 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            @lang('shop::app.components.layouts.header.desktop.bottom.search')
        </a>
    </div>

    <!-- Library / Categories -->
    <div class="bg-spotify-surface rounded-lg flex-1 flex flex-col overflow-hidden">
        <div class="p-4 flex items-center justify-between text-spotify-text-gray">
            <div class="flex items-center gap-2 px-2 py-2 hover:text-white transition-colors cursor-pointer font-bold">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3h7v7H3zM14 3h7v7h-7zM14 14h7v7h-7zM3 14h7v7H3z"/>
                </svg>
                @lang('shop::app.layouts.sidebar.your-library')
            </div>
            <button class="hover:bg-spotify-hover p-2 rounded-full transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll px-2 pb-2">
            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <a
                        href="{{ route('shop.product_or_category.index', $category->url_path) }}"
                        class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover group transition-colors"
                    >
                        <div class="w-12 h-12 rounded-md bg-spotify-card flex items-center justify-center overflow-hidden shrink-0">
                            @if ($category->logo_url)
                                <img src="{{ $category->logo_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-spotify-text-gray font-bold text-xl uppercase">{{ substr($category->name, 0, 1) }}</span>
                            @endif
                        </div>
                        <div class="flex flex-col overflow-hidden">
                            <span class="text-white font-medium truncate">{{ $category->name }}</span>
                            <span class="text-spotify-text-gray text-xs">@lang('shop::app.layouts.sidebar.category')</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</aside>
