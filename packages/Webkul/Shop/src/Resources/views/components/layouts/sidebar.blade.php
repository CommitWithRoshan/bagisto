@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div class="flex w-[350px] flex-col gap-2 max-lg:hidden">
    <!-- Home/Search Section -->
    <div class="rounded-lg bg-spotify-surface p-3">
        <ul class="grid gap-2">
            <li>
                <a
                    href="{{ route('shop.home.index') }}"
                    class="flex items-center gap-5 px-3 py-2 text-base font-bold text-spotify-text-gray transition-all hover:text-white"
                >
                    <span class="icon-home text-2xl"></span>
                    @lang('shop::app.components.layouts.header.home')
                </a>
            </li>

            <li>
                <a
                    href=""
                    class="flex items-center gap-5 px-3 py-2 text-base font-bold text-spotify-text-gray transition-all hover:text-white"
                >
                    <span class="icon-search text-2xl"></span>
                    @lang('shop::app.components.layouts.header.search')
                </a>
            </li>
        </ul>
    </div>

    <!-- Library/Categories Section -->
    <div class="flex-1 overflow-hidden rounded-lg bg-spotify-surface">
        <div class="flex items-center justify-between px-5 py-4">
            <div class="flex items-center gap-3 text-spotify-text-gray transition-all hover:text-white cursor-pointer">
                <span class="icon-collections text-2xl"></span>
                <span class="font-bold">Your Library</span>
            </div>

            <div class="flex items-center gap-2">
                <span class="icon-add text-2xl text-spotify-text-gray hover:bg-spotify-hover rounded-full p-1 cursor-pointer"></span>
                <span class="icon-arrow-right text-2xl text-spotify-text-gray hover:bg-spotify-hover rounded-full p-1 cursor-pointer"></span>
            </div>
        </div>

        <div class="spotify-scroll h-[calc(100vh-280px)] overflow-y-auto px-2 pb-4">
            <div class="grid gap-1">
                @foreach ($categories as $category)
                    <a
                        href="{{ $category->url }}"
                        class="flex items-center gap-3 rounded-md p-2 hover:bg-spotify-hover transition-all group"
                    >
                        <div class="h-12 w-12 flex-none overflow-hidden rounded-md bg-spotify-card">
                            @if ($category->logo_url)
                                <img
                                    src="{{ $category->logo_url }}"
                                    alt="{{ $category->name }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-spotify-hover text-xl font-bold text-spotify-green">
                                    {{ substr($category->name, 0, 1) }}
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-col overflow-hidden">
                            <span class="truncate font-medium text-white">{{ $category->name }}</span>
                            <span class="truncate text-sm text-spotify-text-gray">Category</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
