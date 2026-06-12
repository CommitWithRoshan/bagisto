@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside
    class="flex flex-col w-[300px] bg-spotify-black p-2 gap-y-2 h-full"
    {{ $attributes }}
>
    <!-- Home and Search -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-y-4">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-x-4 text-spotify-text-gray hover:text-white transition-colors font-bold"
        >
            <span class="icon-heart-fill text-2xl"></span>
            @lang('shop::app.customers.account.home')
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-x-4 text-spotify-text-gray hover:text-white transition-colors font-bold"
        >
            <span class="icon-search text-2xl"></span>
            @lang('shop::app.components.layouts.header.desktop.bottom.search')
        </a>
    </div>

    <!-- Library / Categories -->
    <div class="bg-spotify-surface rounded-lg p-4 flex-1 flex flex-col gap-y-4 overflow-hidden">
        <div class="flex items-center gap-x-4 text-spotify-text-gray font-bold px-2">
            <span class="icon-listing text-2xl"></span>
            <span>Your Library</span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll pr-2">
            <ul class="flex flex-col gap-y-1">
                @foreach ($categories as $category)
                    <li>
                        <a
                            href="{{ $category->url }}"
                            class="flex items-center gap-x-3 p-2 rounded-md hover:bg-spotify-hover text-spotify-text-gray hover:text-white transition-all"
                        >
                            <div class="w-12 h-12 bg-spotify-card rounded flex-shrink-0 flex items-center justify-center">
                                @if ($category->logo_url)
                                    <img src="{{ $category->logo_url }}" class="w-full h-full object-cover rounded" alt="{{ $category->name }}">
                                @else
                                    <span class="icon-product text-2xl"></span>
                                @endif
                            </div>
                            <div class="flex flex-col overflow-hidden">
                                <span class="font-medium truncate">{{ $category->name }}</span>
                                <span class="text-xs">Category</span>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</aside>
