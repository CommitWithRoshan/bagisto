@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div {{ $attributes->merge(['class' => 'flex-col gap-2 p-2 bg-spotify-black h-full']) }}>
    <!-- Home and Search -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-all font-bold"
        >
            <span class="icon-heart-fill text-2xl"></span>
            {{ trans('shop::app.customers.account.home') }}
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-all font-bold"
        >
            <span class="icon-search text-2xl"></span>
            {{ trans('shop::app.components.layouts.header.desktop.bottom.search') }}
        </a>
    </div>

    <!-- Your Library / Categories -->
    <div class="bg-spotify-surface rounded-lg flex-1 overflow-hidden flex flex-col">
        <div class="p-4 flex items-center gap-4 text-spotify-text-gray">
            <span class="icon-listing text-2xl"></span>
            <span class="font-bold">{{ trans('shop::app.components.layouts.header.desktop.bottom.categories') }}</span>
        </div>

        <div class="flex-1 overflow-y-auto px-2 spotify-scroll">
            <ul class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <li>
                        <a
                            href="{{ $category->url_path }}"
                            class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover text-spotify-text-gray hover:text-white transition-all"
                        >
                            @if ($category->logo_url)
                                <img
                                    src="{{ $category->logo_url }}"
                                    alt="{{ $category->name }}"
                                    class="w-12 h-12 rounded shadow"
                                >
                            @else
                                <div class="w-12 h-12 rounded bg-spotify-card flex items-center justify-center shadow">
                                    <span class="icon-product text-xl"></span>
                                </div>
                            @endif

                            <div class="flex flex-col">
                                <span class="font-medium text-white">{{ $category->name }}</span>
                                <span class="text-xs">{{ trans('shop::app.components.layouts.header.desktop.bottom.categories') }}</span>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
