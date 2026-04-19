@inject ('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div class="flex h-full w-[280px] flex-col gap-2 bg-spotify-black p-2 max-lg:hidden">
    <!-- Home and Search -->
    <div class="flex flex-col gap-4 rounded-lg bg-spotify-surface p-5 text-spotify-text-gray">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-5 transition-colors hover:text-white"
        >
            <span class="icon-home text-2xl"></span>
            <span class="font-bold">@lang('shop::app.components.layouts.header.home')</span>
        </a>

        <div class="flex items-center gap-5 cursor-pointer transition-colors hover:text-white">
            <span class="icon-search text-2xl"></span>
            <span class="font-bold">@lang('shop::app.components.layouts.header.search')</span>
        </div>
    </div>

    <!-- Library / Categories -->
    <div class="flex flex-1 flex-col overflow-hidden rounded-lg bg-spotify-surface text-spotify-text-gray">
        <div class="flex items-center justify-between p-5">
            <div class="flex items-center gap-3 transition-colors hover:text-white">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">Your Library</span>
            </div>

            <span class="icon-plus cursor-pointer p-1 transition-colors hover:text-white hover:bg-spotify-hover rounded-full"></span>
        </div>

        <div class="spotify-scroll flex-1 overflow-y-auto px-2 pb-4">
            <div class="flex flex-wrap gap-2 px-3 mb-4">
                <span class="rounded-full bg-spotify-hover px-3 py-1 text-xs font-medium text-white cursor-pointer">Categories</span>
            </div>

            <div class="flex flex-col">
                @foreach ($categories as $category)
                    <a
                        href="{{ $category->url }}"
                        class="group flex items-center gap-3 rounded-md p-2 hover:bg-spotify-hover transition-colors"
                    >
                        <div class="h-12 w-12 flex-shrink-0 overflow-hidden rounded-md bg-spotify-card">
                            @if ($category->logo_path)
                                <img
                                    src="{{ $category->logo_url }}"
                                    alt="{{ $category->name }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-spotify-hover to-spotify-card">
                                    <span class="icon-product text-xl text-spotify-text-gray"></span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-col overflow-hidden">
                            <span class="truncate font-medium text-white group-hover:text-spotify-green">
                                {{ $category->name }}
                            </span>
                            <span class="truncate text-xs">
                                Category
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
