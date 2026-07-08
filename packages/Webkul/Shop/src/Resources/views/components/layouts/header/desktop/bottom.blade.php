{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex min-h-[64px] w-full justify-between items-center px-8 bg-spotify-surface/80 backdrop-blur-md sticky top-0 z-20">
    <!-- Navigation Controls -->
    <div class="flex items-center gap-4">
        <button class="w-8 h-8 flex items-center justify-center rounded-full bg-black/40 text-white hover:bg-black/60 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
        </button>
        <button class="w-8 h-8 flex items-center justify-center rounded-full bg-black/40 text-white hover:bg-black/60 transition-colors opacity-50 cursor-not-allowed">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </button>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.before') !!}

        <!-- Search Bar -->
        <div class="relative w-[360px] ml-2">
            <form action="{{ route('shop.search.index') }}" class="flex items-center">
                <div class="absolute left-3 flex items-center pointer-events-none text-spotify-text-gray">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>

                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    class="block w-full py-2.5 pl-10 pr-4 text-sm font-medium text-white placeholder-spotify-text-gray bg-spotify-card border border-white/5 rounded-full hover:bg-spotify-hover focus:bg-spotify-hover focus:border-white/10 outline-none transition-all"
                    placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    aria-required="true"
                    pattern="[^\\]+"
                    required
                >

                @if (core()->getConfigData('catalog.products.settings.image_search'))
                    <div class="absolute right-3 flex items-center">
                        @include('shop::search.images.index')
                    </div>
                @endif
            </form>
        </div>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.after') !!}
    </div>

    <!-- Right Navigation Links -->
    <div class="flex items-center gap-4">
        <!-- Locale and Currency Switchers -->
        <div class="flex items-center gap-4 mr-4 text-spotify-text-gray text-xs font-bold uppercase tracking-wider">
            @if(core()->getCurrentChannel()->currencies()->count() > 1)
                <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
                    <x-slot:toggle>
                        <button class="hover:text-white transition-colors flex items-center gap-1">
                            {{ core()->getCurrentCurrencyCode() }}
                            <span class="icon-arrow-down text-[10px]"></span>
                        </button>
                    </x-slot>
                    <x-slot:content class="!p-0 !bg-spotify-hover !border-white/10">
                        <v-currency-switcher></v-currency-switcher>
                    </x-slot>
                </x-shop::dropdown>
            @endif

            @if(core()->getCurrentChannel()->locales()->count() > 1)
                <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
                    <x-slot:toggle>
                        <button class="hover:text-white transition-colors flex items-center gap-1">
                            <img
                                src="{{ ! empty(core()->getCurrentLocale()->logo_url) ? core()->getCurrentLocale()->logo_url : bagisto_asset('images/default-language.svg') }}"
                                class="w-4 h-3 object-cover rounded-sm"
                                alt="{{ core()->getCurrentLocale()->name }}"
                            />
                            {{ core()->getCurrentLocaleCode() }}
                            <span class="icon-arrow-down text-[10px]"></span>
                        </button>
                    </x-slot>
                    <x-slot:content class="!p-0 !bg-spotify-hover !border-white/10">
                        <v-locale-switcher></v-locale-switcher>
                    </x-slot>
                </x-shop::dropdown>
            @endif
        </div>

        @guest('customer')
            <div class="flex items-center gap-8 mr-4">
                <a href="{{ route('shop.customers.register.index') }}" class="text-spotify-text-gray hover:text-white transition-colors font-bold text-sm">
                    @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
                </a>
                <a href="{{ route('shop.customer.session.create') }}" class="bg-white text-black px-8 py-3 rounded-full font-bold hover:scale-105 transition-transform">
                    @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
                </a>
            </div>
        @endguest

        @auth('customer')
            <div class="flex items-center gap-4">
                @if(core()->getConfigData('catalog.products.settings.compare_option'))
                    <a href="{{ route('shop.compare.index') }}" class="w-8 h-8 flex items-center justify-center text-spotify-text-gray hover:text-white transition-colors" title="@lang('shop::app.components.layouts.header.desktop.bottom.compare')">
                        <span class="icon-compare text-xl"></span>
                    </a>
                @endif

                @if (core()->getConfigData('customer.settings.wishlist.wishlist_option'))
                    <a href="{{ route('shop.customers.account.wishlist.index') }}" class="w-8 h-8 flex items-center justify-center text-spotify-text-gray hover:text-white transition-colors" title="@lang('shop::app.components.layouts.header.desktop.bottom.wishlist')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </a>
                @endif

                {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.mini_cart.before') !!}

                @include('shop::checkout.cart.mini-cart')

                {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.mini_cart.after') !!}

                {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile.before') !!}

                <!-- User profile -->
                <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
                    <x-slot:toggle>
                        <button class="w-8 h-8 flex items-center justify-center rounded-full bg-black/40 hover:bg-black/60 transition-colors overflow-hidden">
                            @if (auth()->guard('customer')->user()->image)
                                <img src="{{ auth()->guard('customer')->user()->image_url }}" alt="{{ auth()->guard('customer')->user()->first_name }}" class="w-full h-full object-cover">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            @endif
                        </button>
                    </x-slot>

                    <x-slot:content class="!p-0 !bg-spotify-hover !border-white/10 !shadow-2xl">
                        <div class="grid gap-1 p-1 min-w-[160px]">
                            <a class="px-3 py-2 text-sm text-white hover:bg-white/10 rounded" href="{{ route('shop.customers.account.profile.index') }}">
                                @lang('shop::app.components.layouts.header.desktop.bottom.profile')
                            </a>
                            <a class="px-3 py-2 text-sm text-white hover:bg-white/10 rounded" href="{{ route('shop.customers.account.orders.index') }}">
                                @lang('shop::app.components.layouts.header.desktop.bottom.orders')
                            </a>

                            <div class="h-px bg-white/10 my-1"></div>

                            <x-shop::form method="DELETE" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout" />
                            <a
                                class="px-3 py-2 text-sm text-white hover:bg-white/10 rounded"
                                href="{{ route('shop.customer.session.destroy') }}"
                                onclick="event.preventDefault(); document.getElementById('customerLogout').submit();"
                            >
                                @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                            </a>
                        </div>
                    </x-slot>
                </x-shop::dropdown>

                {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile.after') !!}
            </div>
        @endauth
    </div>
</div>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-currency-switcher-template"
    >
        <div class="p-1 grid gap-1">
            <span
                class="cursor-pointer px-3 py-2 text-xs text-white hover:bg-white/10 rounded"
                v-for="currency in currencies"
                :class="{'bg-white/10': currency.code == '{{ core()->getCurrentCurrencyCode() }}'}"
                @click="change(currency)"
            >
                @{{ currency.symbol + ' ' + currency.code }}
            </span>
        </div>
    </script>

    <script
        type="text/x-template"
        id="v-locale-switcher-template"
    >
        <div class="p-1 grid gap-1">
            <span
                class="flex cursor-pointer items-center gap-2 px-3 py-2 text-xs text-white hover:bg-white/10 rounded"
                :class="{'bg-white/10': locale.code == '{{ app()->getLocale() }}'}"
                v-for="locale in locales"
                @click="change(locale)"
            >
                <img
                    :src="locale.logo_url || '{{ bagisto_asset('images/default-language.svg') }}'"
                    width="20"
                    height="14"
                    class="rounded-sm"
                />

                @{{ locale.name }}
            </span>
        </div>
    </script>

    <script type="module">
        app.component('v-currency-switcher', {
            template: '#v-currency-switcher-template',
            data() {
                return {
                    currencies: @json(core()->getCurrentChannel()->currencies),
                };
            },
            methods: {
                change(currency) {
                    let url = new URL(window.location.href);
                    url.searchParams.set('currency', currency.code);
                    window.location.href = url.href;
                }
            }
        });

        app.component('v-locale-switcher', {
            template: '#v-locale-switcher-template',
            data() {
                return {
                    locales: @json(core()->getCurrentChannel()->locales()->orderBy('name')->get()),
                };
            },
            methods: {
                change(locale) {
                    let url = new URL(window.location.href);
                    url.searchParams.set('locale', locale.code);
                    window.location.href = url.href;
                }
            }
        });
    </script>
@endpushOnce

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
