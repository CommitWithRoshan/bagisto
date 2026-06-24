@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div {{ $attributes->merge(['class' => 'flex-col bg-black text-spotify-text-gray w-64 h-full p-4 gap-y-4']) }}>
    <!-- Brand Logo -->
    <div class="px-2 py-4">
        <a href="{{ route('shop.home.index') }}">
            <img
                src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                alt="{{ config('app.name') }}"
                class="w-32 brightness-0 invert"
            >
        </a>
    </div>

    <!-- Navigation -->
    <nav class="flex flex-col gap-y-2">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-x-4 px-3 py-2 rounded-md hover:text-white transition-colors group"
        >
            <span class="icon-home text-2xl"></span>
            <span class="font-bold">@lang('shop::app.customers.account.home')</span>
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-x-4 px-3 py-2 rounded-md hover:text-white transition-colors group"
        >
            <span class="icon-search text-2xl"></span>
            <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.search')</span>
        </a>
    </nav>

    <!-- Categories / Library -->
    <div class="flex-1 flex flex-col bg-spotify-surface rounded-lg overflow-hidden mt-2">
        <div class="p-4 shadow-md">
            <div class="flex items-center gap-x-2 px-2 py-2">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.categories')</span>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll px-2 py-4">
            <ul class="flex flex-col gap-y-1">
                @foreach ($categories as $category)
                    <li>
                        <a
                            href="{{ $category->url }}"
                            class="block px-3 py-2 rounded-md hover:bg-spotify-hover hover:text-white transition-colors"
                        >
                            {{ $category->name }}
                        </a>

                        @if ($category->children->count())
                            <ul class="ml-4 mt-1 border-l border-white/10 flex flex-col gap-y-1">
                                @foreach ($category->children as $child)
                                    <li>
                                        <a
                                            href="{{ $child->url }}"
                                            class="block px-3 py-1 text-sm rounded-md hover:bg-spotify-hover hover:text-white transition-colors"
                                        >
                                            {{ $child->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
