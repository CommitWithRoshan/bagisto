@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div class="flex flex-col gap-2 h-full w-[350px] p-2 max-lg:hidden">
    <!-- Home/Search Section -->
    <div class="bg-spotify-card rounded-lg p-4 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <span class="icon-hamburger text-2xl"></span>
            <span>Home</span>
        </a>
        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <span class="icon-search text-2xl"></span>
            <span>Search</span>
        </a>
    </div>

    <!-- Library Section -->
    <div class="bg-spotify-card rounded-lg flex-1 overflow-hidden flex flex-col">
        <div class="p-4 shadow-md">
            <div class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors font-bold">
                <span class="icon-listing text-2xl"></span>
                <span>Your Library</span>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-2 journal-scroll">
            @foreach ($categories as $category)
                <a href="{{ $category->url }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group">
                    <div class="w-12 h-12 bg-spotify-surface rounded flex-shrink-0 flex items-center justify-center overflow-hidden">
                        @if ($category->image_url)
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="icon-product text-2xl text-spotify-text-gray"></span>
                        @endif
                    </div>
                    <div class="flex flex-col overflow-hidden">
                        <span class="text-white font-medium truncate">{{ $category->name }}</span>
                        <span class="text-spotify-text-gray text-sm truncate">Category</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
