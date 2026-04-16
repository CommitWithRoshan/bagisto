@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div class="flex flex-col h-full bg-spotify-black p-2 gap-2 w-[350px] min-w-[350px] max-md:hidden">
    <!-- Home/Search Nav -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-all font-bold">
            <span class="icon-grid-view text-2xl"></span>
            @lang('shop::app.account.account.home')
        </a>
        <div class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-all font-bold cursor-pointer">
            <span class="icon-search text-2xl"></span>
            @lang('shop::app.components.layouts.header.desktop.bottom.search')
        </div>
    </div>

    <!-- Library/Categories -->
    <div class="bg-spotify-surface rounded-lg p-2 flex-1 flex flex-col overflow-hidden">
        <div class="px-4 py-2 flex items-center justify-between text-spotify-text-gray">
            <div class="flex items-center gap-2 hover:text-white transition-all font-bold cursor-pointer">
                <span class="icon-listing text-2xl"></span>
                @lang('shop::app.components.layouts.header.desktop.bottom.categories')
            </div>
            <span class="icon-plus hover:bg-spotify-hover p-1 rounded-full cursor-pointer"></span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll mt-2">
            @foreach ($categories as $category)
                <a
                    href="{{ $category->url }}"
                    class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-all group"
                >
                    <div class="w-12 h-12 bg-spotify-card rounded flex items-center justify-center text-spotify-text-gray group-hover:text-white">
                        <span class="icon-product text-xl"></span>
                    </div>
                    <div class="flex flex-col overflow-hidden">
                        <span class="text-white font-medium truncate">{{ $category->name }}</span>
                        <span class="text-spotify-text-gray text-sm">Category</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
