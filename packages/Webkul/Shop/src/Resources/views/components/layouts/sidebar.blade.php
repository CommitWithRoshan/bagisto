@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div class="flex flex-col gap-2 p-2 w-[350px] max-md:hidden h-full">
    <!-- Home and Search -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12.5 3.55a1 1 0 0 0-1 0l-8 4.75a1 1 0 0 0-.5.86v10.34a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1V9.16a1 1 0 0 0-.5-.86l-8-4.75Z"/>
            </svg>
            @lang('shop::app.customers.account.home')
        </a>
        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
            @lang('shop::app.components.layouts.header.desktop.bottom.search')
        </a>
    </div>

    <!-- Your Library -->
    <div class="bg-spotify-surface rounded-lg p-4 flex-1 flex flex-col gap-4 overflow-hidden">
        <div class="flex items-center gap-4 text-spotify-text-gray font-bold px-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="m16 6 4 14M12 6v14M8 8v12M4 4v16"/>
            </svg>
            @lang('shop::app.components.layouts.sidebar.your-library')
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll flex flex-col gap-2">
            @foreach ($categories as $category)
                <a href="{{ $category->url_path }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group">
                    <div class="w-12 h-12 bg-spotify-card rounded flex items-center justify-center overflow-hidden">
                        @if ($category->logo_path)
                            <img src="{{ Storage::url($category->logo_path) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-spotify-text-gray text-xl font-bold">{{ substr($category->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <div class="flex flex-col">
                        <span class="text-white font-medium">{{ $category->name }}</span>
                        <span class="text-spotify-text-gray text-sm">@lang('shop::app.components.layouts.sidebar.category')</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
