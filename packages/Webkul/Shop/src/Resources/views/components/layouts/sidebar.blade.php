@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div {{ $attributes->merge(['class' => 'w-[280px] flex-col gap-y-2 bg-spotify-black p-2 overflow-hidden']) }}>
    <!-- Home and Search -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-y-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-x-4 text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-heart-fill text-2xl"></span>
            <span class="font-bold">{{ trans('shop::app.customers.account.home') }}</span>
        </a>

        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-x-4 text-spotify-text-gray hover:text-white transition-all">
            <span class="icon-search text-2xl"></span>
            <span class="font-bold">{{ trans('shop::app.components.layouts.header.desktop.bottom.search') }}</span>
        </a>
    </div>

    <!-- Your Library / Categories -->
    <div class="flex-1 bg-spotify-surface rounded-lg p-2 flex flex-col overflow-hidden">
        <div class="px-4 py-3 flex items-center justify-between text-spotify-text-gray">
            <div class="flex items-center gap-x-2 hover:text-white transition-all cursor-pointer">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">@lang('shop::app.components.layouts.sidebar.your-library')</span>
            </div>
            <span class="icon-plus text-xl hover:text-white transition-all cursor-pointer"></span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll px-2">
            @foreach ($categories as $category)
                <a href="{{ route('shop.product_or_category.index', $category->url_path) }}" class="flex items-center gap-x-3 p-2 rounded-md hover:bg-spotify-hover transition-all group">
                    <div class="w-12 h-12 bg-spotify-card rounded flex items-center justify-center overflow-hidden shrink-0">
                        @if ($category->logo_path)
                            <img src="{{ Storage::url($category->logo_path) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="icon-product text-2xl text-spotify-text-gray"></span>
                        @endif
                    </div>
                    <div class="flex flex-col overflow-hidden">
                        <span class="text-white font-medium truncate">{{ $category->name }}</span>
                        <span class="text-spotify-text-gray text-sm">@lang('shop::app.components.layouts.sidebar.category')</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
