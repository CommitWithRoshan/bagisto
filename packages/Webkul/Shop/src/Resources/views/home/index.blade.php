@php
    $channel = core()->getCurrentChannel();
@endphp

<!-- SEO Meta Content -->
@push ('meta')
    <meta
        name="title"
        content="{{ $channel->home_seo['meta_title'] ?? '' }}"
    />

    <meta
        name="description"
        content="{{ $channel->home_seo['meta_description'] ?? '' }}"
    />

    <meta
        name="keywords"
        content="{{ $channel->home_seo['meta_keywords'] ?? '' }}"
    />
@endPush

@push('scripts')
    @if(! empty($categories))
        <script>
            localStorage.setItem('categories', JSON.stringify(@json($categories)));
        </script>
    @endif
@endpush

<x-shop::layouts>
    <!-- Page Title -->
    <x-slot:title>
        {{  $channel->home_seo['meta_title'] ?? '' }}
    </x-slot>

    <div class="flex flex-col gap-8 pb-12 bg-gradient-to-b from-zinc-800 to-spotify-surface pt-6">
        <!-- Hero Section / Featured -->
        <div class="px-8">
             <div class="flex flex-wrap gap-4">
                @php $featuredCategories = core()->getCurrentChannel()->root_category->children->take(6); @endphp
                @foreach ($featuredCategories as $category)
                    <a href="{{ $category->url }}" class="flex items-center gap-4 bg-white/10 hover:bg-white/20 transition-all rounded overflow-hidden w-full md:w-[calc(50%-1rem)] xl:w-[calc(33.33%-1rem)] group relative">
                        <div class="w-20 h-20 shadow-xl overflow-hidden flex-shrink-0">
                            @if ($category->image_url)
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-spotify-green/20">
                                    <span class="icon-product text-spotify-green text-2xl"></span>
                                </div>
                            @endif
                        </div>
                        <span class="text-white font-bold text-base">{{ $category->name }}</span>

                        <div class="absolute right-4 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                            <div class="w-12 h-12 rounded-full bg-spotify-green flex items-center justify-center text-black shadow-xl">
                                <span class="icon-arrow-right text-xl ml-0.5"></span>
                            </div>
                        </div>
                    </a>
                @endforeach
             </div>
        </div>

        <!-- Loop over the theme customization -->
        @foreach ($customizations as $customization)
            @php ($data = $customization->options) @endphp

            <!-- Static content -->
            @switch ($customization->type)
                @case ($customization::IMAGE_CAROUSEL)
                    <!-- Image Carousel styled as Spotify Banner -->
                    <div class="px-8">
                        <x-shop::carousel
                            :options="$data"
                            aria-label="{{ trans('shop::app.home.index.image-carousel') }}"
                        />
                    </div>
                    @break

                @case ($customization::STATIC_CONTENT)
                    @if (! empty($data['html']))
                        <div class="px-8 text-gray-300">
                            {!! $data['html'] !!}
                        </div>
                    @endif
                    @break

                @case ($customization::CATEGORY_CAROUSEL)
                    <div class="px-8">
                        <x-shop::categories.carousel
                            :title="$data['title'] ?? ''"
                            :src="route('shop.api.categories.index', $data['filters'] ?? [])"
                            :navigation-link="route('shop.home.index')"
                            aria-label="{{ trans('shop::app.home.index.categories-carousel') }}"
                        />
                    </div>
                    @break

                @case ($customization::PRODUCT_CAROUSEL)
                    <x-shop::products.carousel
                        :title="$data['title'] ?? ''"
                        :src="route('shop.api.products.index', $data['filters'] ?? [])"
                        :navigation-link="route('shop.search.index', $data['filters'] ?? [])"
                        aria-label="{{ trans('shop::app.home.index.product-carousel') }}"
                    />
                    @break
            @endswitch
        @endforeach
    </div>
</x-shop::layouts>
