<!--
    The category repository is injected directly here because there is no way
    to retrieve it from the view composer, as this is an anonymous component.
-->
@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div class="flex flex-col gap-2 w-[350px] max-lg:hidden">
    <!-- Top Navigation Card -->
    <div class="bg-spotify-surface rounded-lg p-3">
        <div class="px-3 py-4 mb-4">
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

        <ul class="grid gap-2">
            <li>
                <a
                    href="{{ route('shop.home.index') }}"
                    class="flex items-center gap-5 px-3 py-2 text-spotify-text-gray hover:text-white transition-all font-bold"
                >
                    <span class="icon-heart-fill text-2xl"></span>
                    @lang('shop::app.customers.account.home')
                </a>
            </li>

            <li>
                <a
                    href="{{ route('shop.search.index') }}"
                    class="flex items-center gap-5 px-3 py-2 text-spotify-text-gray hover:text-white transition-all font-bold"
                >
                    <span class="icon-search text-2xl"></span>
                    @lang('shop::app.components.layouts.header.desktop.bottom.search')
                </a>
            </li>
        </ul>
    </div>

    <!-- Library/Categories Card -->
    <div class="flex-1 bg-spotify-surface rounded-lg p-3 flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-3 py-2 mb-2">
            <div class="flex items-center gap-3 text-spotify-text-gray">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">Your Store</span>
            </div>

            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-plus text-xl"></span>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll">
            <ul class="grid gap-1">
                @foreach ($categories as $category)
                    <li>
                        <a
                            href="{{ $category->url }}"
                            class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-all group"
                        >
                            <div class="w-12 h-12 rounded bg-spotify-card flex items-center justify-center overflow-hidden shrink-0">
                                @if ($category->logo_path)
                                    <img
                                        src="{{ $category->logo_url }}"
                                        alt="{{ $category->name }}"
                                        class="w-full h-full object-cover"
                                    >
                                @else
                                    <span class="icon-product text-spotify-text-gray text-xl group-hover:text-white transition-all"></span>
                                @endif
                            </div>

                            <div class="flex flex-col overflow-hidden">
                                <span class="text-white font-medium truncate">{{ $category->name }}</span>
                                <span class="text-spotify-text-gray text-sm">Category</span>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
