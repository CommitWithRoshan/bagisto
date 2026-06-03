@php
    $showCompare = (bool) core()->getConfigData('catalog.products.settings.compare_option');

    $showWishlist = (bool) core()->getConfigData('customer.settings.wishlist.wishlist_option');
@endphp

<div class="flex flex-wrap gap-4 px-4 pt-4 pb-4 lg:hidden bg-spotify-surface/80 backdrop-blur-md">
    <div class="flex items-center justify-between w-full">
        <!-- Left Navigation -->
        <div class="flex items-center gap-x-3">
            {!! view_render_event('bagisto.shop.components.layouts.header.mobile.drawer.before') !!}

            <v-mobile-drawer></v-mobile-drawer>

            {!! view_render_event('bagisto.shop.components.layouts.header.mobile.drawer.after') !!}

            {!! view_render_event('bagisto.shop.components.layouts.header.mobile.logo.before') !!}

            <a
                href="{{ route('shop.home.index') }}"
                aria-label="@lang('shop::app.components.layouts.header.mobile.bagisto')"
            >
                <img
                    src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                    alt="{{ config('app.name') }}"
                    width="100"
                    class="invert"
                >
            </a>

            {!! view_render_event('bagisto.shop.components.layouts.header.mobile.logo.after') !!}
        </div>

        <!-- Right Navigation -->
        <div class="flex items-center gap-x-4">
            {!! view_render_event('bagisto.shop.components.layouts.header.mobile.compare.before') !!}

            @if($showCompare)
                <a
                    href="{{ route('shop.compare.index') }}"
                    aria-label="@lang('shop::app.components.layouts.header.mobile.compare')"
                    class="text-spotify-text-gray"
                >
                    <span class="text-xl cursor-pointer icon-compare"></span>
                </a>
            @endif

            {!! view_render_event('bagisto.shop.components.layouts.header.mobile.compare.after') !!}

            {!! view_render_event('bagisto.shop.components.layouts.header.mobile.mini_cart.before') !!}

            @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
                @include('shop::checkout.cart.mini-cart')
            @endif

            {!! view_render_event('bagisto.shop.components.layouts.header.mobile.mini_cart.after') !!}

            <a
                href="{{ route('shop.customers.account.index') }}"
                aria-label="@lang('shop::app.components.layouts.header.mobile.account')"
                class="text-spotify-text-gray"
            >
                <span class="text-xl cursor-pointer icon-users"></span>
            </a>
        </div>
    </div>

    {!! view_render_event('bagisto.shop.components.layouts.header.mobile.search.before') !!}

    <form action="{{ route('shop.search.index') }}" class="flex items-center w-full">
        <div class="relative w-full">
            <div class="icon-search pointer-events-none absolute top-1/2 -translate-y-1/2 flex items-center text-lg ltr:left-3 rtl:right-3 text-spotify-text-gray"></div>

            <input
                type="text"
                class="block w-full rounded-full bg-spotify-hover border-none px-10 py-2.5 text-sm font-medium text-white placeholder-spotify-text-gray focus:ring-2 focus:ring-white outline-none"
                name="query"
                value="{{ request('query') }}"
                placeholder="@lang('shop::app.components.layouts.header.mobile.search-text')"
                required
            >
        </div>
    </form>

    {!! view_render_event('bagisto.shop.components.layouts.header.mobile.search.after') !!}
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

                <x-slot:header>
                    <div class="flex items-center justify-between">
                        <a href="{{ route('shop.home.index') }}">
                            <img
                                src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                                alt="{{ config('app.name') }}"
                                width="100"
                            >
                        </a>
                    </div>
                </x-slot>

                <x-slot:content class="!p-0">
                    <div class="p-4 border-b border-zinc-200">
                        <div class="grid grid-cols-[auto_1fr] items-center gap-4 rounded-xl border border-zinc-200 p-2.5">
                            <div>
                                <img
                                src="{{ auth()->user()?->image_url ??  bagisto_asset('images/user-placeholder.png') }}"
                                    class="h-[50px] w-[50px] rounded-full"
                                >
                            </div>

                            @guest('customer')
                                <a href="{{ route('shop.customer.session.create') }}" class="flex text-base font-medium">
                                    @lang('shop::app.components.layouts.header.mobile.login')
                                    <i class="icon-double-arrow text-xl ltr:ml-2 rtl:mr-2"></i>
                                </a>
                            @endguest

                            @auth('customer')
                                <div class="flex flex-col justify-between" v-pre>
                                    <p class="text-lg font-bold">Hello! {{ auth()->user()?->first_name }}</p>
                                    <p class="text-xs text-zinc-500">{{ auth()->user()?->email }}</p>
                                </div>
                            @endauth
                        </div>
                    </div>

                    <v-mobile-category ref="mobileCategory"></v-mobile-category>
                </x-slot>
            </x-shop::drawer>
        </script>

    <script type="text/x-template" id="v-mobile-category-template">
        <div class="relative h-full overflow-hidden">
            <div class="flex h-full transition-transform duration-300" :class="{'ltr:translate-x-0 rtl:translate-x-0': currentViewLevel !== 'third', 'ltr:-translate-x-full rtl:translate-x-full': currentViewLevel === 'third'}">
                <div class="flex-shrink-0 w-full h-full px-6 overflow-auto">
                    <div class="py-4">
                        <div v-for="category in categories" :key="category.id" class="mb-2">
                            <div class="flex items-center justify-between py-2 cursor-pointer">
                                <a :href="category.url" class="text-base font-bold text-black">@{{ category.name }}</a>
                            </div>
                            <div v-if="category.children && category.children.length">
                                <div v-for="secondLevelCategory in category.children" :key="secondLevelCategory.id">
                                    <div class="flex items-center justify-between py-2 cursor-pointer" @click="showThirdLevel(secondLevelCategory, category, $event)">
                                        <a :href="secondLevelCategory.url" class="text-sm font-medium">@{{ secondLevelCategory.name }}</a>
                                        <span v-if="secondLevelCategory.children && secondLevelCategory.children.length" class="icon-arrow-right rtl:icon-arrow-left"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex-shrink-0 w-full h-full" v-if="currentViewLevel === 'third'">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <button @click="goBackToMainView" class="flex items-center gap-2">
                            <span class="text-lg icon-arrow-left rtl:icon-arrow-right"></span>
                            <div class="text-base font-medium">@lang('shop::app.components.layouts.header.mobile.back-button')</div>
                        </button>
                    </div>
                    <div class="px-6 py-4">
                        <div v-for="thirdLevelCategory in currentSecondLevelCategory?.children" :key="thirdLevelCategory.id" class="mb-2">
                            <a :href="thirdLevelCategory.url" class="block py-2 text-sm">@{{ thirdLevelCategory.name }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </script>

    <script type="module">
        app.component('v-mobile-category', {
            template: '#v-mobile-category-template',
            data() {
                return  {
                    categories: [],
                    currentViewLevel: 'main',
                    currentSecondLevelCategory: null,
                }
            },
            mounted() { this.initCategories(); },
            methods: {
                initCategories() {
                    try {
                        const stored = localStorage.getItem('categories');
                        if (stored) { this.categories = JSON.parse(stored); return; }
                    } catch (e) {}
                    this.getCategories();
                },
                getCategories() {
                    this.$axios.get("{{ route('shop.api.categories.tree') }}")
                        .then(response => {
                            this.categories = response.data.data;
                            localStorage.setItem('categories', JSON.stringify(this.categories));
                        });
                },
                showThirdLevel(secondLevelCategory, parentCategory, event) {
                    if (secondLevelCategory.children && secondLevelCategory.children.length) {
                        this.currentSecondLevelCategory = secondLevelCategory;
                        this.currentViewLevel = 'third';
                        if (event) { event.preventDefault(); event.stopPropagation(); }
                    }
                },
                goBackToMainView() { this.currentViewLevel = 'main'; }
            },
        });

        app.component('v-mobile-drawer', {
            template: '#v-mobile-drawer-template',
            methods: { onDrawerClose() { if (this.$refs.mobileCategory) this.$refs.mobileCategory.currentViewLevel = 'main'; } },
        });
    </script>
@endPushOnce
