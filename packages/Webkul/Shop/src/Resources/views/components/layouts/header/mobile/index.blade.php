@php
    $showCompare = (bool) core()->getConfigData('catalog.products.settings.compare_option');
@endphp

<div class="flex flex-wrap gap-4 px-4 pt-4 pb-4 shadow-sm lg:hidden bg-spotify-surface/80 backdrop-blur-md sticky top-0 z-10">
    <div class="flex items-center justify-between w-full">
        <div class="flex items-center gap-x-1.5">
            <v-mobile-drawer></v-mobile-drawer>

            <a href="{{ route('shop.home.index') }}" class="max-h-[30px]">
                <img
                    src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                    alt="{{ config('app.name') }}"
                    width="131"
                    height="29"
                    class="brightness-0 invert"
                >
            </a>
        </div>

        <div class="flex items-center gap-x-5">
            @if($showCompare)
                <a href="{{ route('shop.compare.index') }}" class="text-spotify-text-gray">
                    <span class="text-2xl icon-compare"></span>
                </a>
            @endif

            @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
                @include('shop::checkout.cart.mini-cart')
            @endif

            <a href="{{ route('shop.customers.account.index') }}" class="text-spotify-text-gray">
                <span class="text-2xl icon-users"></span>
            </a>
        </div>
    </div>

    <!-- Search Catalog Form -->
    <form action="{{ route('shop.search.index') }}" class="flex items-center w-full">
        <div class="relative w-full">
            <div class="icon-search pointer-events-none absolute top-1/2 -translate-y-1/2 flex items-center text-xl text-spotify-text-gray ltr:left-3 rtl:right-3"></div>
            <input
                type="text"
                class="block w-full rounded-full border border-white/5 bg-spotify-card px-11 py-2 text-sm font-medium text-white outline-none"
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
        <x-shop::drawer position="left" width="100%" @close="onDrawerClose">
            <x-slot:toggle>
                <span class="text-2xl cursor-pointer icon-hamburger text-spotify-text-gray"></span>
            </x-slot>

            <x-slot:header class="bg-spotify-black border-white/5">
                <div class="flex items-center justify-between">
                    <a href="{{ route('shop.home.index') }}">
                        <img
                            src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                            alt="{{ config('app.name') }}"
                            width="131"
                            height="29"
                            class="brightness-0 invert"
                        >
                    </a>
                </div>
            </x-slot>

            <x-slot:content class="!p-0 bg-spotify-black">
                <!-- Mobile category view -->
                <v-mobile-category ref="mobileCategory"></v-mobile-category>
            </x-slot>
        </x-shop::drawer>
    </script>

    <script type="text/x-template" id="v-mobile-category-template">
        <div class="flex flex-col h-full bg-spotify-black">
            <div class="flex-1 overflow-y-auto p-4">
                <div v-for="category in categories" :key="category.id" class="mb-4">
                    <a :href="category.url" class="text-xl font-bold text-white mb-2 block">@{{ category.name }}</a>
                    <div v-if="category.children && category.children.length" class="pl-4">
                        <a v-for="child in category.children" :key="child.id" :href="child.url" class="text-spotify-text-gray py-2 block hover:text-white">@{{ child.name }}</a>
                    </div>
                </div>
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
                    this.$axios.get("{{ route('shop.api.categories.tree') }}")
                        .then(response => { this.categories = response.data.data; })
                }
            }
        });

        app.component('v-mobile-drawer', {
            template: '#v-mobile-drawer-template',
            methods: { onDrawerClose() {} }
        });
    </script>
@endPushOnce
