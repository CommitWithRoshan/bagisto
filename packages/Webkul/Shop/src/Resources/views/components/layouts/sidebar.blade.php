@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div class="flex w-[300px] flex-col gap-2 max-lg:hidden">
    <!-- Home/Search Navigation -->
    <div class="rounded-lg bg-spotify-surface p-4">
        <ul class="grid gap-4">
            <li>
                <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 font-bold text-white transition hover:text-white">
                    <span class="icon-heart-fill text-2xl"></span>
                    @lang('shop::app.customers.account.home')
                </a>
            </li>

            <li>
                <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 font-bold text-spotify-text-gray transition hover:text-white">
                    <span class="icon-search text-2xl"></span>
                    Search
                </a>
            </li>
        </ul>
    </div>

    <!-- Your Library Section -->
    <div class="flex-1 overflow-hidden rounded-lg bg-spotify-surface flex flex-col">
        <div class="flex items-center justify-between p-4 shadow-md">
            <div class="flex items-center gap-2 text-spotify-text-gray transition hover:text-white cursor-pointer">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">Your Library</span>
            </div>

            <span class="icon-plus text-spotify-text-gray hover:text-white cursor-pointer"></span>
        </div>

        <div class="flex-1 overflow-y-auto p-2 spotify-scroll">
            <div class="grid gap-2">
                @foreach ($categories as $category)
                    <a href="{{ $category->url }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition group">
                        <div class="h-12 w-12 flex-shrink-0 overflow-hidden rounded-md bg-spotify-card">
                            @if ($category->logo_url)
                                <img src="{{ $category->logo_url }}" alt="{{ $category->name }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-spotify-hover text-spotify-text-gray">
                                    <span class="icon-product text-xl"></span>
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
