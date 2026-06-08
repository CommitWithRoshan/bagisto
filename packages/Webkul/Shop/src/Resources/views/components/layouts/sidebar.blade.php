@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside {{ $attributes->merge(['class' => 'w-72 flex-col gap-2']) }}>
    <!-- Home/Search Navigation -->
    <div class="bg-spotify-surface rounded-lg p-3">
        <ul class="grid gap-2">
            <li>
                <a
                    href="{{ route('shop.home.index') }}"
                    class="flex items-center gap-5 px-4 py-3 text-spotify-text-gray font-bold hover:text-white transition-colors group"
                >
                    <span class="icon-heart text-2xl group-hover:text-white"></span>
                    @lang('shop::app.customers.account.home')
                </a>
            </li>
            <li>
                <a
                    href="{{ route('shop.search.index') }}"
                    class="flex items-center gap-5 px-4 py-3 text-spotify-text-gray font-bold hover:text-white transition-colors group"
                >
                    <span class="icon-search text-2xl group-hover:text-white"></span>
                    @lang('shop::app.components.layouts.header.desktop.bottom.search')
                </a>
            </li>
        </ul>
    </div>

    <!-- Library/Categories -->
    <div class="flex-1 bg-spotify-surface rounded-lg p-3 overflow-hidden flex flex-col">
        <div class="px-4 py-3 mb-2 flex items-center justify-between">
            <div class="flex items-center gap-3 text-spotify-text-gray font-bold hover:text-white transition-colors cursor-pointer">
                <span class="icon-listing text-2xl"></span>
                <span>Your Library</span>
            </div>
            <span class="icon-plus text-spotify-text-gray hover:text-white cursor-pointer p-1 hover:bg-spotify-hover rounded-full transition-colors"></span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll px-2">
            <div class="grid gap-1">
                @foreach($categories as $category)
                    <a
                        href="{{ $category->url }}"
                        class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover group transition-colors"
                    >
                        <div class="w-12 h-12 rounded-md bg-spotify-card flex-shrink-0 overflow-hidden relative">
                            @if($category->logo_url)
                                <img src="{{ $category->logo_url }}" class="w-full h-full object-cover" alt="{{ $category->name }}">
                            @else
                                <div class="w-full h-full shimmer-dark"></div>
                            @endif
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-white font-medium truncate">{{ $category->name }}</p>
                            <p class="text-spotify-text-gray text-sm truncate">Category</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</aside>
