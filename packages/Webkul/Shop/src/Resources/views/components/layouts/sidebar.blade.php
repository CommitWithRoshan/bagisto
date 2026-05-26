@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-2 p-2 w-[300px] h-full bg-black']) }}>
    <!-- Top Navigation -->
    <div class="flex flex-col gap-6 p-5 rounded-lg bg-spotify-surface">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-5 text-spotify-text-gray hover:text-white transition-colors duration-300 group"
        >
            <span class="icon-heart-fill text-2xl group-hover:scale-105 transition-transform"></span>
            <span class="font-bold text-base">@lang('shop::app.customers.account.home')</span>
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-5 text-spotify-text-gray hover:text-white transition-colors duration-300 group"
        >
            <span class="icon-search text-2xl group-hover:scale-105 transition-transform"></span>
            <span class="font-bold text-base">@lang('shop::app.components.layouts.header.desktop.bottom.search')</span>
        </a>
    </div>

    <!-- Library / Categories -->
    <div class="flex flex-col flex-1 min-h-0 rounded-lg bg-spotify-surface overflow-hidden">
        <div class="flex items-center gap-3 px-5 py-4 text-spotify-text-gray">
            <span class="icon-listing text-2xl"></span>
            <span class="font-bold text-sm uppercase tracking-wider">@lang('shop::app.components.layouts.header.desktop.bottom.categories')</span>
        </div>

        <div class="flex-1 overflow-y-auto px-2 pb-2 spotify-scroll">
            @foreach ($categories as $category)
                <a
                    href="{{ $category->url }}"
                    class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover group transition-colors duration-200"
                >
                    <div class="flex-shrink-0 w-12 h-12 rounded bg-spotify-card flex items-center justify-center overflow-hidden shadow-lg">
                        @if ($category->logo_url)
                            <img
                                src="{{ $category->logo_url }}"
                                class="w-full h-full object-cover"
                                alt="{{ $category->name }}"
                            >
                        @else
                            <span class="icon-product text-2xl text-spotify-text-gray group-hover:text-white transition-colors"></span>
                        @endif
                    </div>

                    <div class="flex flex-col min-w-0">
                        <span class="font-semibold text-white truncate">
                            {{ $category->name }}
                        </span>

                        <span class="text-xs text-spotify-text-gray font-medium">
                            Category
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
