@php
    $showCompare = (bool) core()->getConfigData('catalog.products.settings.compare_option');
@endphp

<div class="flex flex-col gap-4 px-4 pt-6 pb-4 bg-spotify-surface/80 backdrop-blur-md lg:hidden">
    <div class="flex items-center justify-between w-full">
        <!-- Left Navigation -->
        <div class="flex items-center gap-x-4">
            <v-mobile-drawer></v-mobile-drawer>

            <a href="{{ route('shop.home.index') }}" class="max-h-[30px]">
                <img
                    src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                    alt="{{ config('app.name') }}"
                    width="100"
                    height="22"
                    class="brightness-0 invert"
                >
            </a>
        </div>

        <!-- Right Navigation -->
        <div class="flex items-center gap-x-5">
            @if($showCompare)
                <a href="{{ route('shop.compare.index') }}" class="text-spotify-text-gray">
                    <span class="text-2xl icon-compare"></span>
                </a>
            @endif

            @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
                @include('shop::checkout.cart.mini-cart')
            @endif

            <a href="{{ route('shop.customer.session.create') }}" class="text-spotify-text-gray">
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
                name="query"
                value="{{ request('query') }}"
                class="block w-full rounded-full bg-spotify-hover py-2.5 px-10 text-sm font-medium text-white placeholder-spotify-text-gray outline-none"
                placeholder="@lang('shop::app.components.layouts.header.mobile.search-text')"
                required
            >
        </div>
    </form>
</div>

@pushOnce('scripts')
    <script type="text/x-template" id="v-mobile-drawer-template">
            <x-shop::drawer
                position="left"
                width="80%"
                @close="onDrawerClose"
            >
                <x-slot:toggle>
                    <span class="text-2xl cursor-pointer icon-hamburger text-white"></span>
                </x-slot>

                <x-slot:header class="bg-spotify-black border-none">
                    <div class="flex items-center justify-between">
                        <a href="{{ route('shop.home.index') }}">
                            <img
                                src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                                alt="{{ config('app.name') }}"
                                width="100"
                                class="brightness-0 invert"
                            >
                        </a>
                    </div>
                </x-slot>

                <x-slot:content class="!p-0 bg-spotify-black h-full">
                    <div class="p-4">
                        <div class="grid gap-6">
                            <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-xl font-bold text-white">
                                <span class="icon-home text-2xl"></span>
                                @lang('shop::app.components.layouts.header.home')
                            </a>

                            <div class="h-[1px] bg-spotify-hover w-full"></div>

                            <v-mobile-category ref="mobileCategory"></v-mobile-category>
                        </div>
                    </div>
                </x-slot>
            </x-shop::drawer>
    </script>

    <script type="text/x-template" id="v-mobile-category-template">
        <div class="grid gap-4">
            <div v-for="category in categories" :key="category.id">
                <a :href="category.url" class="text-lg font-bold text-spotify-text-gray hover:text-white transition-colors">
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
                        return;
                    }
                    this.$axios.get("{{ route('shop.api.categories.tree') }}")
                        .then(response => {
                            this.categories = response.data.data;
                            localStorage.setItem('categories', JSON.stringify(this.categories));
                        });
                }
            }
        });

        app.component('v-mobile-drawer', {
            template: '#v-mobile-drawer-template',
            methods: {
                onDrawerClose() {}
            },
        });
    </script>
@endPushOnce
