@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div {{ $attributes->merge(['class' => 'flex-col gap-2 bg-spotify-black p-2 w-[300px] h-full']) }}>
    <!-- Top Navigation -->
    <div class="flex flex-col gap-4 bg-spotify-surface rounded-lg p-4">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-all"
        >
            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                <path d="M12.5 3.247a1 1 0 0 0-1 0L4 7.557V20h4.5v-6a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1v6H20V7.557l-7.5-4.31z"></path>
            </svg>
            <span class="font-bold">@lang('shop::app.customers.account.home')</span>
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-all"
        >
            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                <path d="M10.533 1.271a9.262 9.262 0 1 0 5.738 16.535l4.514 4.514a1 1 0 0 0 1.414-1.414l-4.514-4.514a9.262 9.262 0 0 0-7.152-15.135zm0 2a7.262 7.262 0 1 1 0 14.524 7.262 7.262 0 0 1 0-14.524z"></path>
            </svg>
            <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.search')</span>
        </a>
    </div>

    <!-- Library / Categories -->
    <div class="flex flex-col flex-1 bg-spotify-surface rounded-lg p-4 overflow-hidden">
        <div class="flex items-center gap-2 text-spotify-text-gray mb-4">
            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                <path d="M3 22a1 1 0 0 1-1-1V3a1 1 0 0 1 2 0v18a1 1 0 0 1-1 1zM15.5 2.134A1 1 0 0 0 14 3v18a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V3a1 1 0 0 0-1.5-.866L15.5 5.134zM16 19.464V5.536l4 2.31v13.928l-4-2.31zM10 2a1 1 0 0 0-1 1v18a1 1 0 1 0 2 0V3a1 1 0 0 0-1-1z"></path>
            </svg>
            <span class="font-bold text-sm">Your Library</span>
        </div>

        <div class="flex flex-col gap-2 overflow-y-auto spotify-scroll pr-2">
            @foreach ($categories as $category)
                <a
                    href="{{ $category->url_path }}"
                    class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover text-spotify-text-gray hover:text-white transition-all group"
                >
                    @if ($category->logo_path)
                        <img
                            src="{{ $category->logo_url }}"
                            alt="{{ $category->name }}"
                            class="w-12 h-12 rounded-md object-cover"
                        >
                    @else
                        <div class="w-12 h-12 rounded-md bg-spotify-card flex items-center justify-center group-hover:bg-spotify-hover">
                            <span class="icon-product text-xl"></span>
                        </div>
                    @endif

                    <div class="flex flex-col overflow-hidden">
                        <span class="font-medium truncate">{{ $category->name }}</span>
                        <span class="text-xs">Category</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
