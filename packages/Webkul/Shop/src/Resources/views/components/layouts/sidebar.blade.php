@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside {{ $attributes->merge(['class' => 'flex-col gap-2']) }}>
    <!-- Top Navigation Card -->
    <div class="bg-spotify-card rounded-lg p-3 flex flex-col gap-4">
        <div class="px-3 py-2">
            <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors duration-300 font-bold">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12.5 3.483a.75.75 0 0 0-1 0L3.75 9.94V21a.75.75 0 0 0 .75.75h5.5V14.75h4v7h5.5a.75.75 0 0 0 .75-.75V9.94l-7.75-6.457ZM21.25 9.94l-7.75-6.457a2.25 2.25 0 0 0-3 0L2.75 9.94a.75.75 0 0 0-.25.56V21A2.25 2.25 0 0 0 4.75 23.25h5.5a.75.75 0 0 0 .75-.75v-7h2v7a.75.75 0 0 0 .75.75h5.5A2.25 2.25 0 0 0 21.25 21V10.5a.75.75 0 0 0-.25-.56Z"/>
                </svg>
                <span>@lang('shop::app.customers.account.home')</span>
            </a>
        </div>

        <div class="px-3 py-2">
            <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors duration-300 font-bold">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <span>@lang('shop::app.components.layouts.header.desktop.bottom.search')</span>
            </a>
        </div>
    </div>

    <!-- Library/Categories Card -->
    <div class="bg-spotify-card rounded-lg flex-1 flex flex-col overflow-hidden">
        <div class="px-6 py-4 flex items-center justify-between shadow-lg z-10">
            <div class="flex items-center gap-3 text-spotify-text-gray hover:text-white transition-colors cursor-pointer font-bold">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                <span>@lang('shop::app.components.layouts.header.desktop.bottom.categories')</span>
            </div>

            <button class="text-spotify-text-gray hover:text-white hover:bg-spotify-hover p-1 rounded-full transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </button>
        </div>

        <!-- Category List -->
        <div class="flex-1 overflow-y-auto spotify-scroll px-2 py-2">
            @foreach ($categories as $category)
                <a
                    href="{{ route('shop.product_or_category.index', $category->url_path) }}"
                    class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover group transition-all"
                >
                    <div class="w-12 h-12 rounded bg-spotify-surface flex-shrink-0 overflow-hidden">
                        @if ($category->logo_url)
                            <img src="{{ $category->logo_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-spotify-text-gray">
                                <span class="text-xl">#</span>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="text-white font-medium truncate group-hover:text-spotify-green transition-colors">
                            {{ $category->name }}
                        </span>
                        <span class="text-spotify-text-gray text-xs truncate">
                            @lang('shop::app.components.products.card.category')
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</aside>
