@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div class="flex flex-col w-[300px] gap-2 max-lg:hidden">
    <!-- Home/Search Box -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors duration-300 font-bold">
            <span class="icon-listing text-2xl"></span>
            @lang('shop::app.components.layouts.header.home')
        </a>

        <a href="" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors duration-300 font-bold">
            <span class="icon-search text-2xl"></span>
            @lang('shop::app.components.layouts.header.search')
        </a>
    </div>

    <!-- Library/Categories Box -->
    <div class="bg-spotify-surface rounded-lg flex-1 flex flex-col min-h-0">
        <div class="p-4 shadow-md">
            <div class="flex items-center gap-2 text-spotify-text-gray font-bold">
                <span class="icon-product text-2xl"></span>
                @lang('shop::app.components.categories.sidebar.list-title')
            </div>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll p-2">
            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <a
                        href="{{ $category->url }}"
                        class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors duration-200 group"
                    >
                        <div class="w-12 h-12 bg-spotify-card rounded flex items-center justify-center overflow-hidden">
                            @if ($category->logo_url)
                                <img src="{{ $category->logo_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="icon-product text-spotify-text-gray text-xl group-hover:text-white"></span>
                            @endif
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="text-white font-medium truncate">{{ $category->name }}</span>
                            <span class="text-spotify-text-gray text-sm truncate">Category</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
