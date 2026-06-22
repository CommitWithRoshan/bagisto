@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div {{ $attributes->merge(['class' => 'w-[280px] flex-col gap-2 p-2 bg-spotify-black']) }}>
    <!-- Top Section: Home/Search -->
    <div class="flex flex-col gap-4 p-5 rounded-lg bg-spotify-surface">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-5 text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-heart-fill text-2xl"></span>
            <span class="font-bold">@lang('shop::app.customers.account.home')</span>
        </a>

        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-5 text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-search text-2xl"></span>
            <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.search')</span>
        </a>
    </div>

    <!-- Bottom Section: Library/Categories -->
    <div class="flex flex-col flex-1 gap-4 p-5 rounded-lg bg-spotify-surface overflow-hidden">
        <div class="flex items-center gap-3 text-spotify-text-gray">
            <span class="icon-listing text-2xl"></span>
            <span class="font-bold uppercase text-xs tracking-widest">@lang('shop::app.components.layouts.header.desktop.bottom.categories')</span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll -mr-2 pr-2">
            <ul class="flex flex-col gap-2">
                @foreach ($categories as $category)
                    <li>
                        <a href="{{ $category->url }}" class="block py-2 text-spotify-text-gray hover:text-white transition-colors">
                            {{ $category->name }}
                        </a>

                        @if ($category->children->count())
                            <ul class="flex flex-col gap-1 ltr:ml-4 rtl:mr-4 border-l border-white/5 ltr:pl-4 rtl:pr-4">
                                @foreach ($category->children as $child)
                                    <li>
                                        <a href="{{ $child->url }}" class="block py-1 text-sm text-spotify-text-gray hover:text-white transition-colors">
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
