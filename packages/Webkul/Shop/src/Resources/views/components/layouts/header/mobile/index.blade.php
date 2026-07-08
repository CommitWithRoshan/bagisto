@php
    $showCompare = (bool) core()->getConfigData('catalog.products.settings.compare_option');
    $showWishlist = (bool) core()->getConfigData('customer.settings.wishlist.wishlist_option');
@endphp

<div class="flex flex-wrap gap-4 px-4 pt-6 pb-4 lg:hidden bg-spotify-black border-b border-white/5">
    <div class="flex items-center justify-between w-full">
        <!-- Left Navigation -->
        <div class="flex items-center gap-x-3">
            {!! view_render_event('bagisto.shop.components.layouts.header.mobile.drawer.before') !!}

            <!-- Drawer -->
            <v-mobile-drawer></v-mobile-drawer>

            {!! view_render_event('bagisto.shop.components.layouts.header.mobile.drawer.after') !!}

            {!! view_render_event('bagisto.shop.components.layouts.header.mobile.logo.before') !!}

            <a
                href="{{ route('shop.home.index') }}"
                class="max-h-[30px]"
                aria-label="@lang('shop::app.components.layouts.header.mobile.bagisto')"
            >
                <img
                    src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                    alt="{{ config('app.name') }}"
                    class="brightness-0 invert h-6"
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
                    class="text-spotify-text-gray hover:text-white"
                    aria-label="@lang('shop::app.components.layouts.header.mobile.compare')"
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

            <!-- User profile -->
            @auth('customer')
                <a
                    href="{{ route('shop.customers.account.index') }}"
                    class="w-8 h-8 flex items-center justify-center rounded-full bg-spotify-hover text-white overflow-hidden"
                    aria-label="@lang('shop::app.components.layouts.header.mobile.account')"
                >
                    @if (auth()->guard('customer')->user()->image)
                        <img src="{{ auth()->guard('customer')->user()->image_url }}" alt="{{ auth()->guard('customer')->user()->first_name }}" class="w-full h-full object-cover">
                    @else
                        <span class="icon-users text-xl"></span>
                    @endif
                </a>
            @endauth

            @guest('customer')
                <a
                    href="{{ route('shop.customer.session.create') }}"
                    class="text-spotify-text-gray hover:text-white"
                    aria-label="@lang('shop::app.components.layouts.header.mobile.account')"
                >
                    <span class="icon-users text-xl"></span>
                </a>
            @endguest
        </div>
    </div>

    {!! view_render_event('bagisto.shop.components.layouts.header.mobile.search.before') !!}

    <!-- Search Bar -->
    <form action="{{ route('shop.search.index') }}" class="flex items-center w-full">
        <div class="relative w-full">
            <div class="icon-search pointer-events-none absolute top-3 flex items-center text-xl text-spotify-text-gray ltr:left-3 rtl:right-3"></div>

            <input
                type="text"
                class="block w-full rounded-full bg-spotify-card border border-white/5 px-10 py-2.5 text-sm font-medium text-white placeholder-spotify-text-gray outline-none focus:bg-spotify-hover transition-all"
                name="query"
                value="{{ request('query') }}"
                placeholder="@lang('shop::app.components.layouts.header.mobile.search-text')"
                aria-label="@lang('shop::app.components.layouts.header.mobile.search')"
                required
            >

            @if (core()->getConfigData('catalog.products.settings.image_search'))
                <div class="absolute right-3 top-2.5">
                    @include('shop::search.images.index')
                </div>
            @endif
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
                    <span class="text-2xl cursor-pointer icon-hamburger text-spotify-text-gray"></span>
                </x-slot>

                <x-slot:header class="!bg-spotify-surface border-b border-white/5">
                    <div class="flex items-center justify-between">
                        <a href="{{ route('shop.home.index') }}">
                            <img
                                src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                                alt="{{ config('app.name') }}"
                                class="brightness-0 invert h-6"
                            >
                        </a>
                    </div>
                </x-slot>

                <x-slot:content class="!p-0 !bg-spotify-black">
                    <!-- Account Profile Hero Section -->
                    <div class="p-4 border-b border-white/5">
                        <div class="grid grid-cols-[auto_1fr] items-center gap-4 rounded-xl border border-white/5 p-3 bg-spotify-surface">
                            <div>
                                <img
                                src="{{ auth()->user()?->image_url ??  bagisto_asset('images/user-placeholder.png') }}"
                                    class="h-[50px] w-[50px] rounded-full object-cover"
                                >
                            </div>

                            @guest('customer')
                                <a
                                    href="{{ route('shop.customer.session.create') }}"
                                    class="flex items-center text-base font-bold text-white"
                                >
                                    @lang('shop::app.components.layouts.header.mobile.login')
                                    <i class="icon-double-arrow text-xl ltr:ml-2 rtl:mr-2"></i>
                                </a>
                            @endguest

                            @auth('customer')
                                <div class="flex flex-col overflow-hidden" v-pre>
                                    <p class="text-lg font-bold text-white truncate">@lang('shop::app.components.layouts.header.mobile.welcome'), {{ auth()->user()?->first_name }}</p>
                                    <p class="text-xs text-spotify-text-gray truncate">{{ auth()->user()?->email }}</p>
                                </div>
                            @endauth
                        </div>
                    </div>

                    {!! view_render_event('bagisto.shop.components.layouts.header.mobile.drawer.categories.before') !!}

                    <!-- Mobile category view -->
                    <v-mobile-category ref="mobileCategory"></v-mobile-category>

                    {!! view_render_event('bagisto.shop.components.layouts.header.mobile.drawer.categories.after') !!}
                </x-slot>

                <x-slot:footer class="!bg-spotify-surface border-t border-white/5">
                    <!-- Localization & Currency Section -->
                    @if(core()->getCurrentChannel()->locales()->count() > 1 || core()->getCurrentChannel()->currencies()->count() > 1 )
                        <div class="flex items-center justify-around py-3">
                            <!-- Currency -->
                            <x-shop::drawer position="bottom" width="100%">
                                <x-slot:toggle>
                                    <div class="text-xs font-bold text-spotify-text-gray uppercase tracking-widest px-4 py-2 hover:text-white transition-colors" role="button">
                                        {{ core()->getCurrentCurrencyCode() }}
                                    </div>
                                </x-slot>
                                <x-slot:header class="!bg-spotify-hover border-b border-white/5">
                                    <p class="text-sm font-bold text-white uppercase tracking-widest">@lang('shop::app.components.layouts.header.mobile.currencies')</p>
                                </x-slot>
                                <x-slot:content class="!p-0 !bg-spotify-hover">
                                    <v-currency-switcher></v-currency-switcher>
                                </x-slot>
                            </x-shop::drawer>

                            <span class="h-4 w-px bg-white/10"></span>

                            <!-- Locale -->
                            <x-shop::drawer position="bottom" width="100%">
                                <x-slot:toggle>
                                    <div class="text-xs font-bold text-spotify-text-gray uppercase tracking-widest px-4 py-2 hover:text-white transition-colors flex items-center gap-2" role="button">
                                        <img src="{{ ! empty(core()->getCurrentLocale()->logo_url) ? core()->getCurrentLocale()->logo_url : bagisto_asset('images/default-language.svg') }}" class="w-4 h-3 rounded-sm" />
                                        {{ core()->getCurrentLocaleCode() }}
                                    </div>
                                </x-slot>
                                <x-slot:header class="!bg-spotify-hover border-b border-white/5">
                                    <p class="text-sm font-bold text-white uppercase tracking-widest">@lang('shop::app.components.layouts.header.mobile.locales')</p>
                                </x-slot>
                                <x-slot:content class="!p-0 !bg-spotify-hover">
                                    <v-locale-switcher></v-locale-switcher>
                                </x-slot>
                            </x-shop::drawer>
                        </div>
                    @endif
                </x-slot>
            </x-shop::drawer>
        </script>

    <script type="text/x-template" id="v-mobile-category-template">
        <div class="relative h-full overflow-hidden bg-spotify-black">
            <div class="flex h-full transition-transform duration-300" :class="{'ltr:translate-x-0 rtl:translate-x-0': currentViewLevel !== 'third', 'ltr:-translate-x-full rtl:translate-x-full': currentViewLevel === 'third'}">
                <!-- First level view -->
                <div class="flex-shrink-0 w-full h-full px-4 overflow-auto">
                    <div class="py-2">
                        <div v-for="category in categories" :key="category.id" class="mb-1">
                            <div class="flex items-center justify-between py-3 px-2 rounded-md hover:bg-spotify-hover transition-colors">
                                <a :href="category.url" class="text-sm font-bold text-white">@{{ category.name }}</a>
                                <span v-if="category.children && category.children.length" class="icon-arrow-right text-spotify-text-gray" @click.stop="showThirdLevel(category, null, $event)"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sub-level view (Mocking for simplicity) -->
                <div class="flex-shrink-0 w-full h-full bg-spotify-black" v-if="currentViewLevel === 'third'">
                    <div class="px-4 py-3 border-b border-white/5 bg-spotify-surface">
                        <button @click="goBackToMainView" class="flex items-center gap-2 text-white font-bold text-sm">
                            <span class="icon-arrow-left"></span>
                            @lang('shop::app.components.layouts.header.mobile.back-button')
                        </button>
                    </div>
                    <div class="px-4 py-2 overflow-auto">
                        <div v-for="child in currentSecondLevelCategory?.children" :key="child.id" class="py-3 px-2 rounded-md hover:bg-spotify-hover transition-colors">
                            <a :href="child.url" class="text-sm font-bold text-white">@{{ child.name }}</a>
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
            mounted() {
                this.initCategories();
            },
            methods: {
                initCategories() {
                    try {
                        const stored = localStorage.getItem('categories');
                        if (stored) {
                            this.categories = JSON.parse(stored);
                            return;
                        }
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
                showThirdLevel(category, parent, event) {
                    this.currentSecondLevelCategory = category;
                    this.currentViewLevel = 'third';
                },
                goBackToMainView() {
                    this.currentViewLevel = 'main';
                }
            },
        });

        app.component('v-mobile-drawer', {
            template: '#v-mobile-drawer-template',
            methods: {
                onDrawerClose() {
                    this.$refs.mobileCategory.currentViewLevel = 'main';
                }
            },
        });
    </script>
@endPushOnce
