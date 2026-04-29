<!--
    This code needs to be refactored to reduce the amount of PHP in the Blade
    template as much as possible.
-->
@php
    $showCompare = (bool) core()->getConfigData('catalog.products.settings.compare_option');

    $showWishlist = (bool) core()->getConfigData('customer.settings.wishlist.wishlist_option');
@endphp

<div class="flex flex-col gap-4 lg:hidden bg-spotify-surface/80 backdrop-blur-md p-4 rounded-lg">
    <div class="flex items-center justify-between w-full">
        <!-- Left Navigation -->
        <div class="flex items-center gap-x-4">
            {!! view_render_event('bagisto.shop.components.layouts.header.mobile.drawer.before') !!}

            <!-- Drawer -->
            <v-mobile-drawer>
                <x-slot:toggle>
                    <span class="text-2xl cursor-pointer icon-hamburger text-white"></span>
                </x-slot>
            </v-mobile-drawer>

            {!! view_render_event('bagisto.shop.components.layouts.header.mobile.drawer.after') !!}

            <a
                href="{{ route('shop.home.index') }}"
                aria-label="@lang('shop::app.components.layouts.header.mobile.bagisto')"
            >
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
                <a
                    href="{{ route('shop.compare.index') }}"
                    class="text-spotify-text-gray hover:text-white"
                >
                    <span class="text-2xl cursor-pointer icon-compare"></span>
                </a>
            @endif

            @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
                <div class="text-spotify-text-gray hover:text-white">
                    @include('shop::checkout.cart.mini-cart')
                </div>
            @endif

            <a
                href="{{ route('shop.customers.account.index') }}"
                class="text-spotify-text-gray hover:text-white"
            >
                <span class="text-2xl cursor-pointer icon-users"></span>
            </a>
        </div>
    </div>

    <!-- Search Catalog Form -->
    <form action="{{ route('shop.search.index') }}" class="flex items-center w-full">
        <div class="relative w-full">
            <div class="icon-search pointer-events-none absolute top-1/2 -translate-y-1/2 flex items-center text-xl text-spotify-text-gray ltr:left-4 rtl:right-4"></div>

            <input
                type="text"
                class="block w-full rounded-full border-none bg-spotify-hover px-12 py-3 text-sm font-medium text-white placeholder-spotify-text-gray focus:ring-2 focus:ring-white outline-none"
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
        <x-shop::drawer
            position="left"
            width="100%"
            @close="onDrawerClose"
        >
            <x-slot:toggle>
                <slot name="toggle">
                    <span class="text-2xl cursor-pointer icon-hamburger"></span>
                </slot>
            </x-slot>

            <x-slot:header>
                <div class="flex items-center justify-between">
                    <a href="{{ route('shop.home.index') }}">
                        <img
                            src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                            alt="{{ config('app.name') }}"
                            width="131"
                            height="29"
                            class="brightness-0"
                        >
                    </a>
                </div>
            </x-slot>

            <x-slot:content class="!p-0 bg-white">
                <!-- Account Profile Hero Section -->
                <div class="p-4 border-b border-zinc-200">
                    <div class="grid grid-cols-[auto_1fr] items-center gap-4 rounded-xl border border-zinc-200 p-2.5">
                        <div>
                            <img
                                src="{{ auth()->user()?->image_url ??  bagisto_asset('images/user-placeholder.png') }}"
                                class="h-[60px] w-[60px] rounded-full"
                            >
                        </div>

                        @guest('customer')
                            <a
                                href="{{ route('shop.customer.session.create') }}"
                                class="flex text-base font-medium text-black"
                            >
                                @lang('shop::app.components.layouts.header.mobile.login')

                                <i class="icon-double-arrow text-2xl ltr:ml-2.5 rtl:mr-2.5"></i>
                            </a>
                        @endguest

                        @auth('customer')
                            <div class="flex flex-col justify-between gap-2.5" v-pre>
                                <p class="text-2xl break-all font-medium text-black">Hello! {{ auth()->user()?->first_name }}</p>
                                <p class="no-underline text-zinc-500">{{ auth()->user()?->email }}</p>
                            </div>
                        @endauth
                    </div>
                </div>

                {!! view_render_event('bagisto.shop.components.layouts.header.mobile.drawer.categories.before') !!}

                <!-- Mobile category view -->
                <v-mobile-category ref="mobileCategory"></v-mobile-category>

                {!! view_render_event('bagisto.shop.components.layouts.header.mobile.drawer.categories.after') !!}
            </x-slot>

            <x-slot:footer>
                @if(core()->getCurrentChannel()->locales()->count() > 1 || core()->getCurrentChannel()->currencies()->count() > 1 )
                    <div class="fixed bottom-0 z-10 grid w-full max-w-full grid-cols-[1fr_auto_1fr] items-center justify-items-center border-t border-zinc-200 bg-white px-5 ltr:left-0 rtl:right-0">
                        <!-- Currency Drawer -->
                        <x-shop::drawer position="bottom" width="100%">
                            <x-slot:toggle>
                                <div class="flex cursor-pointer items-center gap-x-2.5 px-2.5 py-3.5 text-lg font-medium uppercase text-black" role="button" v-pre>
                                    {{ core()->getCurrentCurrency()->symbol . ' ' . core()->getCurrentCurrencyCode() }}
                                </div>
                            </x-slot>

                            <x-slot:header>
                                <p class="text-lg font-semibold text-black">@lang('shop::app.components.layouts.header.mobile.currencies')</p>
                            </x-slot>

                            <x-slot:content class="!px-0">
                                <v-currency-switcher></v-currency-switcher>
                            </x-slot>
                        </x-shop::drawer>

                        <span class="h-5 w-0.5 bg-zinc-200"></span>

                        <!-- Locale Drawer -->
                        <x-shop::drawer position="bottom" width="100%">
                            <x-slot:toggle>
                                <div class="flex cursor-pointer items-center gap-x-2.5 px-2.5 py-3.5 text-lg font-medium uppercase text-black" role="button" v-pre>
                                    <img src="{{ ! empty(core()->getCurrentLocale()->logo_url) ? core()->getCurrentLocale()->logo_url : bagisto_asset('images/default-language.svg') }}" class="h-full" alt="Default locale" width="24" height="16" />
                                    {{ core()->getCurrentChannel()->locales()->orderBy('name')->where('code', app()->getLocale())->value('name') }}
                                </div>
                            </x-slot>

                            <x-slot:header>
                                <p class="text-lg font-semibold text-black">@lang('shop::app.components.layouts.header.mobile.locales')</p>
                            </x-slot>

                            <x-slot:content class="!px-0">
                                <v-locale-switcher></v-locale-switcher>
                            </x-slot>
                        </x-shop::drawer>
                    </div>
                @endif
            </x-slot>
        </x-shop::drawer>
    </script>

    <script type="text/x-template" id="v-mobile-category-template">
        <div class="relative h-full overflow-hidden bg-white">
            <div class="flex h-full transition-transform duration-300" :class="{'ltr:translate-x-0 rtl:translate-x-0': currentViewLevel !== 'third', 'ltr:-translate-x-full rtl:translate-x-full': currentViewLevel === 'third'}">
                <div class="flex-shrink-0 w-full h-full px-6 overflow-auto">
                    <div class="py-4">
                        <div v-for="category in categories" :key="category.id" :class="{'mb-2': category.children && category.children.length}">
                            <div class="flex items-center justify-between py-2 cursor-pointer">
                                <a :href="category.url" class="text-base font-medium text-black">@{{ category.name }}</a>
                            </div>
                            <div v-if="category.children && category.children.length">
                                <div v-for="secondLevelCategory in category.children" :key="secondLevelCategory.id">
                                    <div class="flex items-center justify-between py-2 cursor-pointer" @click="showThirdLevel(secondLevelCategory, category, $event)">
                                        <a :href="secondLevelCategory.url" class="text-sm font-normal text-zinc-600">@{{ secondLevelCategory.name }}</a>
                                        <span v-if="secondLevelCategory.children && secondLevelCategory.children.length" class="icon-arrow-right rtl:icon-arrow-left text-black"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex-shrink-0 w-full h-full bg-white" v-if="currentViewLevel === 'third'">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <button @click="goBackToMainView" class="flex items-center gap-2 text-black font-medium">
                            <span class="text-lg icon-arrow-left rtl:icon-arrow-right"></span>
                            @lang('shop::app.components.layouts.header.mobile.back-button')
                        </button>
                    </div>
                    <div class="px-6 py-4 overflow-auto">
                        <div v-for="thirdLevelCategory in currentSecondLevelCategory?.children" :key="thirdLevelCategory.id" class="mb-2">
                            <a :href="thirdLevelCategory.url" class="block py-2 text-sm text-zinc-600">@{{ thirdLevelCategory.name }}</a>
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
                return {
                    categories: [],
                    currentViewLevel: 'main',
                    currentSecondLevelCategory: null,
                    currentParentCategory: null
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
                        })
                        .catch(error => { console.log(error); });
                },
                showThirdLevel(secondLevelCategory, parentCategory, event) {
                    if (secondLevelCategory.children && secondLevelCategory.children.length) {
                        this.currentSecondLevelCategory = secondLevelCategory;
                        this.currentParentCategory = parentCategory;
                        this.currentViewLevel = 'third';
                        if (event) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                    }
                },
                goBackToMainView() { this.currentViewLevel = 'main'; }
            }
        });

        app.component('v-mobile-drawer', {
            template: '#v-mobile-drawer-template',
            methods: {
                onDrawerClose() {
                    if (this.$refs.mobileCategory) {
                        this.$refs.mobileCategory.currentViewLevel = 'main';
                    }
                }
            }
        });
    </script>
@endPushOnce
