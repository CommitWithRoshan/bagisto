@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div class="flex flex-col w-[350px] gap-2 max-lg:hidden">
    <!-- Top Navigation -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-all font-bold"
        >
            <span class="icon-heart-fill text-2xl"></span>
            @lang('shop::app.customers.account.home')
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-all font-bold"
        >
            <span class="icon-search text-2xl"></span>
            @lang('shop::app.components.layouts.header.desktop.bottom.search')
        </a>
    </div>

    <!-- Your Library / Categories -->
    <div class="bg-spotify-surface rounded-lg flex-1 flex flex-col overflow-hidden">
        <div class="p-4 shadow-md">
            <div class="flex items-center gap-4 text-spotify-text-gray">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">Your Library</span>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll p-2">
            <div class="flex flex-col">
                @foreach ($categories as $category)
                    <a
                        href="{{ $category->url_path }}"
                        class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-all group"
                    >
                        <div class="w-12 h-12 bg-spotify-card rounded flex items-center justify-center shrink-0">
                            @if ($category->logo_url)
                                <img
                                    src="{{ $category->logo_url }}"
                                    alt="{{ $category->name }}"
                                    class="w-full h-full object-cover rounded"
                                >
                            @else
                                <span class="icon-product text-xl text-spotify-text-gray group-hover:text-white"></span>
                            @endif
                        </div>

                        <div class="flex flex-col min-w-0">
                            <span class="text-white font-medium truncate">{{ $category->name }}</span>
                            <span class="text-spotify-text-gray text-sm">Category</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
