@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside {{ $attributes->merge(['class' => 'w-[350px] flex-col gap-2']) }}>
    <!-- Home/Search Navigation -->
    <div class="bg-spotify-surface rounded-lg p-3 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 px-3 py-2 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <svg role="img" height="24" width="24" aria-hidden="true" class="fill-current" viewBox="0 0 24 24">
                <path d="M12.5 3.247a1 1 0 0 0-1 0L4 7.577V20h4.5v-6a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1v6H20V7.577l-7.5-4.33zm-2-1.732a3 3 0 0 1 3 0l7.5 4.33a2 2 0 0 1 1 1.732V21a1 1 0 0 1-1 1h-6.5a1 1 0 0 1-1-1v-6h-3v6a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V7.577a2 2 0 0 1 1-1.732l7.5-4.33z"></path>
            </svg>
            @lang('shop::app.sidebar.home')
        </a>

        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 px-3 py-2 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <span class="icon-search text-2xl"></span>
            @lang('shop::app.sidebar.search')
        </a>
    </div>

    <!-- Library/Categories Section -->
    <div class="bg-spotify-surface rounded-lg flex-1 flex flex-col overflow-hidden">
        <div class="p-3 shadow-md">
            <div class="flex items-center justify-between px-3 py-2 text-spotify-text-gray font-bold">
                <div class="flex items-center gap-4">
                    <svg role="img" height="24" width="24" aria-hidden="true" class="fill-current" viewBox="0 0 24 24">
                        <path d="M3 22a1 1 0 0 1-1-1V3a1 1 0 0 1 2 0v18a1 1 0 0 1-1 1zM15.5 2.134A1 1 0 0 0 14 3v18a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V3a1 1 0 0 0-1.5-.866zM16 20V4h4v16h-4zM6.466 4.758a.999.999 0 0 0-.126 1.407l7.727 9.208a1 1 0 0 0 1.533-1.282L6.466 4.758z"></path>
                    </svg>
                    @lang('shop::app.sidebar.your-library')
                </div>
                <button class="hover:bg-spotify-hover p-1 rounded-full transition-colors">
                    <span class="icon-plus text-xl"></span>
                </button>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll p-2">
            @foreach ($categories as $category)
                <a href="{{ $category->url }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group">
                    <div class="w-12 h-12 bg-spotify-card rounded overflow-hidden flex-shrink-0">
                        @if ($category->image_url)
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-500">
                                <span class="icon-product text-white text-xl"></span>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="text-white font-medium truncate">{{ $category->name }}</span>
                        <span class="text-spotify-text-gray text-sm truncate">@lang('shop::app.sidebar.category')</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</aside>
