@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div {{ $attributes->merge(['class' => 'flex-col bg-black w-[280px] p-2 gap-2 h-full']) }}>
    <!-- Branding -->
    <div class="px-4 py-2">
        <a
            href="{{ route('shop.home.index') }}"
            aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.bagisto')"
        >
            <img
                src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                width="131"
                height="29"
                alt="{{ config('app.name') }}"
                class="brightness-0 invert"
            >
        </a>
    </div>

    <!-- Home and Search -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <span class="icon-heart-fill text-2xl"></span>
            @lang('shop::app.customers.account.home')
        </a>

        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <span class="icon-search text-2xl"></span>
            @lang('shop::app.components.layouts.header.desktop.bottom.search')
        </a>
    </div>

    <!-- Library / Categories -->
    <div class="bg-spotify-surface rounded-lg flex-1 overflow-hidden flex flex-col">
        <div class="p-4 flex items-center justify-between text-spotify-text-gray">
            <div class="flex items-center gap-2 font-bold hover:text-white transition-colors cursor-pointer">
                <span class="icon-listing text-2xl"></span>
                <span>Your Library</span>
            </div>
            <span class="icon-plus text-xl hover:text-white cursor-pointer p-1 hover:bg-spotify-hover rounded-full"></span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll px-2 pb-4">
            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <a href="{{ $category->url }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover group transition-colors">
                        <div class="w-12 h-12 bg-spotify-card rounded flex items-center justify-center flex-shrink-0">
                            @if ($category->image_url)
                                <img src="{{ $category->image_url }}" class="w-full h-full object-cover rounded" alt="{{ $category->name }}">
                            @else
                                <span class="icon-product text-2xl text-spotify-text-gray"></span>
                            @endif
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
</div>
