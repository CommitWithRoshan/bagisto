@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside {{ $attributes->merge(['class' => 'flex-col w-72 gap-2']) }}>
    <!-- Home and Search -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <div class="px-2 pb-2">
            <a href="{{ route('shop.home.index') }}" class="inline-block">
                <img
                    src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                    width="131"
                    height="29"
                    alt="{{ config('app.name') }}"
                    class="brightness-0 invert"
                >
            </a>
        </div>

        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 px-2 py-1 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <span class="icon-heart-fill text-2xl"></span>
            @lang('shop::app.customers.account.home')
        </a>

        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 px-2 py-1 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <span class="icon-search text-2xl"></span>
            @lang('shop::app.components.layouts.header.desktop.bottom.search')
        </a>
    </div>

    <!-- Library / Categories -->
    <div class="bg-spotify-surface rounded-lg p-2 flex-1 flex flex-col overflow-hidden">
        <div class="px-4 py-3 flex items-center justify-between text-spotify-text-gray">
            <div class="flex items-center gap-2 font-bold hover:text-white transition-colors cursor-pointer">
                <span class="icon-listing text-2xl"></span>
                <span>Your Library</span>
            </div>
            <span class="icon-plus text-xl hover:text-white transition-colors cursor-pointer"></span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll px-2 pb-2">
            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <a href="{{ $category->url }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group">
                        <div class="w-12 h-12 bg-spotify-card rounded overflow-hidden flex-shrink-0">
                            @if ($category->image_url)
                                <img src="{{ $category->image_url }}" class="w-full h-full object-cover" alt="{{ $category->name }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-spotify-hover text-spotify-text-gray">
                                    <span class="icon-product text-2xl"></span>
                                </div>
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
</aside>
