@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside
    {{ $attributes->merge(['class' => 'flex-col w-[280px] bg-spotify-black gap-2']) }}
>
    <!-- Top Navigation -->
    <div class="bg-spotify-surface rounded-lg p-6 flex flex-col gap-y-4">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-x-4"
        >
            <img
                src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                class="h-10 w-auto invert"
                alt="{{ config('app.name') }}"
            />
        </a>

        <nav class="flex flex-col gap-y-4 mt-2">
            <a
                href="{{ route('shop.home.index') }}"
                class="flex items-center gap-x-4 text-spotify-text-gray hover:text-white transition-all font-bold"
            >
                <span class="icon-home text-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12.5 3.553L5 8V19h6v-5h2v5h6V8l-7.5-4.447zM11.5 2.1l8.5 5.037V20h-8v-5h-2v5H2V7.137L10.5 2.1a1 1 0 011 0z"/>
                    </svg>
                </span>
                {{ trans('shop::app.customers.account.home') }}
            </a>

            <a
                href="{{ route('shop.search.index') }}"
                class="flex items-center gap-x-4 text-spotify-text-gray hover:text-white transition-all font-bold"
            >
                <span class="icon-search text-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </span>
                {{ trans('shop::app.components.layouts.header.desktop.bottom.search') }}
            </a>
        </nav>
    </div>

    <!-- Library/Categories Section -->
    <div class="flex-1 bg-spotify-surface rounded-lg overflow-hidden flex flex-col">
        <div class="p-6 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-x-3 text-spotify-text-gray font-bold">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3h18v18H3zM3 9h18M3 15h18M9 3v18M15 3v18"></path>
                </svg>
                {{ trans('shop::app.components.layouts.header.desktop.bottom.categories') }}
            </div>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll px-3 py-2">
            @foreach ($categories as $category)
                <a
                    href="{{ $category->url_path }}"
                    class="flex items-center gap-x-3 p-3 rounded-md hover:bg-spotify-hover transition-all group"
                >
                    <div class="w-12 h-12 bg-spotify-card rounded shadow-md overflow-hidden flex-shrink-0">
                        @if ($category->logo_url)
                            <img
                                src="{{ $category->logo_url }}"
                                class="w-full h-full object-cover"
                                alt="{{ $category->name }}"
                            />
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold">
                                {{ substr($category->name, 0, 1) }}
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col overflow-hidden">
                        <span class="text-white font-medium truncate group-hover:text-spotify-green transition-all">
                            {{ $category->name }}
                        </span>
                        <span class="text-spotify-text-gray text-xs">
                            Category
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</aside>
