@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

<div {{ $attributes->merge(['class' => 'flex-col w-72 bg-spotify-black p-2 gap-y-2']) }}>
    <!-- Navigation Links -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-y-4">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-x-4 text-spotify-text-gray hover:text-white transition-all font-bold"
        >
            <span class="icon-heart-fill text-2xl"></span>
            {{ trans('shop::app.customers.account.home') }}
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-x-4 text-spotify-text-gray hover:text-white transition-all font-bold"
        >
            <span class="icon-search text-2xl"></span>
            {{ trans('shop::app.components.layouts.header.desktop.bottom.search') }}
        </a>
    </div>

    <!-- Category Library -->
    <div class="bg-spotify-surface rounded-lg flex-1 flex flex-col overflow-hidden">
        <div class="p-4 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-x-4 text-spotify-text-gray font-bold">
                <span class="icon-grid-view text-2xl"></span>
                <span>{{ trans('shop::app.components.layouts.header.desktop.bottom.categories') }}</span>
            </div>

            <button class="text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-plus text-xl"></span>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll p-2">
            @php
                $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
            @endphp

            <div class="flex flex-col gap-y-1">
                @foreach ($categories as $category)
                    <a
                        href="{{ $category->url_path }}"
                        class="flex items-center gap-x-4 p-2 rounded-md hover:bg-spotify-hover transition-all group"
                    >
                        <div class="w-12 h-12 bg-spotify-card rounded flex items-center justify-center text-spotify-text-gray group-hover:text-white">
                            <span class="icon-product text-2xl"></span>
                        </div>

                        <div class="flex flex-col overflow-hidden">
                            <span class="text-white font-medium truncate">
                                {{ $category->name }}
                            </span>
                            <span class="text-spotify-text-gray text-sm">
                                {{ trans('shop::app.components.products.view.category-title') }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
