@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside {{ $attributes->merge(['class' => 'flex flex-col gap-2 w-[300px] p-2 bg-spotify-black h-full']) }}>
    <!-- Logo Section -->
    <div class="p-6">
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

    <!-- Top Navigation -->
    <div class="flex flex-col gap-y-4 p-4 rounded-lg bg-spotify-surface">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-x-4 text-spotify-text-gray hover:text-white transition-all font-bold"
        >
            <span class="icon-home text-2xl"></span>
            @lang('shop::app.customers.account.home')
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-x-4 text-spotify-text-gray hover:text-white transition-all font-bold"
        >
            <span class="icon-search text-2xl"></span>
            @lang('shop::app.components.layouts.header.desktop.bottom.search')
        </a>
    </div>

    <!-- Categories Section -->
    <div class="flex-1 flex flex-col gap-y-4 p-4 rounded-lg bg-spotify-surface overflow-hidden">
        <div class="flex items-center gap-x-2 text-spotify-text-gray">
            <span class="icon-layout text-2xl"></span>
            <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.categories')</span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll">
            <ul class="flex flex-col gap-y-2">
                @foreach ($categories as $category)
                    <li>
                        <a
                            href="{{ $category->url }}"
                            class="block py-2 px-2 rounded hover:bg-spotify-hover text-spotify-text-gray hover:text-white transition-all font-medium"
                        >
                            {{ $category->name }}
                        </a>

                        @if ($category->children->count())
                            <ul class="flex flex-col gap-y-1 ml-4 mt-1 border-l border-spotify-hover">
                                @foreach ($category->children as $child)
                                    <li>
                                        <a
                                            href="{{ $child->url }}"
                                            class="block py-1 px-4 text-sm text-spotify-text-gray hover:text-white transition-all"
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
</aside>
