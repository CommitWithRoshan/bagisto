@php
    $showCompare = (bool) core()->getConfigData('catalog.products.settings.compare_option');
@endphp

<div class="flex flex-col gap-4 px-4 pt-6 pb-4 lg:hidden bg-spotify-surface/80 backdrop-blur-md">
    <div class="flex items-center justify-between w-full">
        <!-- Left Navigation -->
        <div class="flex items-center gap-x-3">
            <v-mobile-drawer></v-mobile-drawer>

            <a href="{{ route('shop.home.index') }}" class="max-h-[30px]">
                <img
                    src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                    alt="{{ config('app.name') }}"
                    width="100"
                    height="22"
                >
            </a>
        </div>

        <!-- Right Navigation -->
        <div class="flex items-center gap-x-4">
            @if($showCompare)
                <a href="{{ route('shop.compare.index') }}" class="text-spotify-text-gray">
                    <span class="text-2xl icon-compare"></span>
                </a>
            @endif

            @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
                <div class="text-spotify-text-gray">
                    @include('shop::checkout.cart.mini-cart')
                </div>
            @endif

            <a href="{{ route('shop.customers.account.index') }}" class="text-spotify-text-gray">
                <span class="text-2xl icon-users"></span>
            </a>
        </div>
    </div>

    <!-- Search Form -->
    <form action="{{ route('shop.search.index') }}" class="flex items-center w-full">
        <div class="relative w-full">
            <div class="icon-search pointer-events-none absolute top-1/2 -translate-y-1/2 flex items-center text-xl text-spotify-text-gray ltr:left-3 rtl:right-3"></div>

            <input
                type="text"
                class="block w-full rounded-full border border-transparent bg-spotify-hover px-11 py-2.5 text-sm font-medium text-white outline-none focus:ring-1 focus:ring-white"
                name="query"
                value="{{ request('query') }}"
                placeholder="@lang('shop::app.components.layouts.header.mobile.search-text')"
                required
            >
        </div>
    </form>
</div>

@pushOnce('scripts')
    <script type="text/x-template" id="v-mobile-drawer-template">
        <x-shop::drawer position="left" width="280px">
            <x-slot:toggle>
                <div class="w-8 h-8 flex items-center justify-center rounded-full bg-black/40 text-white">
                    <span class="text-xl icon-hamburger"></span>
                </div>
            </x-slot>

            <x-slot:header class="bg-spotify-black border-none">
                <div class="flex items-center justify-between">
                    <img src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}" width="100">
                </div>
            </x-slot>

            <x-slot:content class="!p-0 bg-spotify-black h-full">
                <div class="flex flex-col p-4 gap-6">
                    <div class="flex flex-col gap-4">
                        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white font-bold">
                            <span class="icon-heart-fill text-2xl"></span>
                            @lang('shop::app.customers.account.home')
                        </a>
                        <a href="#" class="flex items-center gap-4 text-spotify-text-gray hover:text-white font-bold">
                            <span class="icon-search text-2xl"></span>
                            @lang('shop::app.components.layouts.header.desktop.bottom.search')
                        </a>
                    </div>

                    <div class="border-t border-white/10 pt-6">
                        <p class="text-spotify-text-gray font-bold mb-4 uppercase text-xs tracking-widest">@lang('shop::app.components.layouts.header.desktop.bottom.categories')</p>
                        <v-mobile-category></v-mobile-category>
                    </div>
                </div>
            </x-slot:content>
        </x-shop::drawer>
    </script>

    <script type="text/x-template" id="v-mobile-category-template">
        <div class="flex flex-col gap-2">
            <div v-for="category in categories" :key="category.id" class="flex flex-col">
                <a :href="category.url" class="py-2 text-spotify-text-gray hover:text-white transition-all">
                    @{{ category.name }}
                </a>
            </div>
        </div>
    </script>

    <script type="module">
        app.component('v-mobile-category', {
            template: '#v-mobile-category-template',
            data() {
                return { categories: [] }
            },
            mounted() {
                this.getCategories();
            },
            methods: {
                getCategories() {
                    const stored = localStorage.getItem('categories');
                    if (stored) {
                        this.categories = JSON.parse(stored);
                    } else {
                        this.$axios.get("{{ route('shop.api.categories.tree') }}")
                            .then(response => {
                                this.categories = response.data.data;
                                localStorage.setItem('categories', JSON.stringify(this.categories));
                            });
                    }
                }
            }
        });

        app.component('v-mobile-drawer', {
            template: '#v-mobile-drawer-template'
        });
    </script>
@endPushOnce
