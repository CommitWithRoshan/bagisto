@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div {{ $attributes->merge(['class' => 'flex-col gap-2 w-[280px] p-2 bg-spotify-black h-full hidden md:flex']) }}>
    <!-- Top Navigation -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 px-2">
            <img
                src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                alt="{{ config('app.name') }}"
                class="w-24 invert"
            >
        </a>

        <div class="flex flex-col gap-3 mt-4">
            <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-all font-bold px-2 py-1">
                <span class="icon-heart-fill text-2xl"></span>
                {{ trans('shop::app.customers.account.home') }}
            </a>

            <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-all font-bold px-2 py-1">
                <span class="icon-search text-2xl"></span>
                {{ trans('shop::app.components.layouts.header.desktop.bottom.search') }}
            </a>
        </div>
    </div>

    <!-- Category Library -->
    <div class="bg-spotify-surface rounded-lg p-4 flex-1 flex flex-col gap-4 overflow-hidden">
        <div class="flex items-center justify-between px-2">
            <div class="flex items-center gap-4 text-spotify-text-gray font-bold">
                <span class="icon-listing text-2xl"></span>
                Your Library
            </div>
            <span class="icon-plus text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll mt-2">
            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <a
                        href="{{ $category->url }}"
                        class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-all group"
                    >
                        <div class="w-12 h-12 bg-spotify-card rounded flex items-center justify-center overflow-hidden shrink-0">
                            @if ($category->logo_path)
                                <img src="{{ $category->logo_url }}" class="w-full h-full object-cover">
                            @else
                                <span class="icon-product text-2xl text-spotify-text-gray"></span>
                            @endif
                        </div>
                        <div class="flex flex-col overflow-hidden">
                            <span class="text-white font-medium truncate">{{ $category->name }}</span>
                            <span class="text-spotify-text-gray text-sm truncate">Category</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
