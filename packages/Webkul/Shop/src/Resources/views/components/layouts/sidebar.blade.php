@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div {{ $attributes->merge(['class' => 'flex-col w-72 gap-2']) }}>
    <!-- Logo -->
    <div class="bg-spotify-surface rounded-lg p-6">
        <a href="{{ route('shop.home.index') }}">
            <img
                src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                class="w-32 invert"
                alt="Logo"
            >
        </a>
    </div>

    <!-- Home/Search Navigation -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors font-bold px-2 py-1">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12.5 3.247a1 1 0 0 0-1 0L4 7.577V20h4.5v-6a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1v6H20V7.577l-7.5-4.33zm-2-1.732a3 3 0 0 1 3 0l7.5 4.33a2 2 0 0 1 1 1.732V21a1 1 0 0 1-1 1h-6.5a1 1 0 0 1-1-1v-6h-3v6a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V7.577a2 2 0 0 1 1-1.732l7.5-4.33z"></path>
            </svg>
            @lang('shop::app.customers.account.home')
        </a>

        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors font-bold px-2 py-1">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M10.533 1.27a9.262 9.262 0 1 0 5.739 16.506l4.71 4.71a1.034 1.034 0 0 0 1.464-1.462l-4.71-4.71a9.26 9.26 0 0 0-7.203-15.044zm0 2.068a7.195 7.195 0 1 1 0 14.39 7.195 7.195 0 0 1 0-14.39z"></path>
            </svg>
            @lang('shop::app.components.layouts.header.desktop.bottom.search')
        </a>
    </div>

    <!-- Library/Categories -->
    <div class="bg-spotify-surface rounded-lg flex-1 flex flex-col min-h-0">
        <div class="p-4 flex items-center justify-between text-spotify-text-gray">
            <div class="flex items-center gap-2 px-2 py-1 font-bold">
                 <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M3 22a1 1 0 0 1-1-1V3a1 1 0 0 1 2 0v18a1 1 0 0 1-1 1zM15.5 2.134A1 1 0 0 0 14 3v18a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V3a1 1 0 0 0-1.5-.866L15.5 2.134zM16 19.554V4.446L20 6.755v10.49l-4-2.31zM6.5 2h6a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1h-6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1zm1 18h4V4h-4v16z"></path>
                </svg>
                <span>Your Library</span>
            </div>
            <button class="hover:text-white transition-colors p-1">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M11.25 11.25V4.5a.75.75 0 0 1 1.5 0v6.75H19.5a.75.75 0 0 1 0 1.5h-6.75V19.5a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75z"></path>
                </svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll px-2 pb-4">
            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <a href="{{ $category->url_path }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group">
                        <div class="w-12 h-12 bg-spotify-card rounded overflow-hidden flex-shrink-0">
                            @if ($category->logo_url)
                                <img src="{{ $category->logo_url }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-spotify-hover text-spotify-text-gray">
                                    <span class="icon-product text-xl"></span>
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="text-white font-medium truncate">{{ $category->name }}</span>
                            <span class="text-spotify-text-gray text-xs">Category</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
