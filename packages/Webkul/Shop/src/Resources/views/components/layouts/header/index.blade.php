{!! view_render_event('bagisto.shop.layout.header.before') !!}

<header class="sticky top-0 z-20 bg-spotify-surface/80 backdrop-blur-md px-6 py-4">
    <div class="flex items-center justify-between">
        <!-- Navigation Buttons -->
        <div class="flex items-center gap-4">
            <div class="flex gap-2">
                <button class="w-8 h-8 flex items-center justify-center bg-spotify-black rounded-full text-spotify-text-gray hover:text-white transition-colors cursor-not-allowed">
                    <span class="icon-arrow-left text-xl"></span>
                </button>
                <button class="w-8 h-8 flex items-center justify-center bg-spotify-black rounded-full text-spotify-text-gray hover:text-white transition-colors cursor-not-allowed">
                    <span class="icon-arrow-right text-xl"></span>
                </button>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="flex-1 max-w-lg mx-4">
            <div class="relative group">
                <span class="icon-search absolute left-4 top-1/2 -translate-y-1/2 text-spotify-text-gray group-focus-within:text-white transition-colors text-xl"></span>
                <input
                    type="text"
                    placeholder="Search for products, categories..."
                    class="w-full bg-spotify-hover border-none rounded-full py-3 pl-12 pr-4 text-white text-sm placeholder:text-spotify-text-gray focus:ring-2 focus:ring-white transition-all"
                >
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-6">
            <!-- Locales/Currency Switcher (simplified) -->
            <div class="flex gap-3 text-xs text-spotify-text-gray">
                <x-shop::dropdown>
                    <x-slot:toggle>
                        <div class="cursor-pointer hover:text-white transition-colors">
                            {{ core()->getCurrentCurrencyCode() }}
                        </div>
                    </x-slot>
                    <x-slot:content class="!p-0 bg-spotify-card border border-spotify-hover">
                        <v-currency-switcher></v-currency-switcher>
                    </x-slot>
                </x-shop::dropdown>

                <x-shop::dropdown>
                    <x-slot:toggle>
                        <div class="cursor-pointer hover:text-white transition-colors">
                            {{ core()->getCurrentLocale()->name }}
                        </div>
                    </x-slot>
                    <x-slot:content class="!p-0 bg-spotify-card border border-spotify-hover text-white">
                        <v-locale-switcher></v-locale-switcher>
                    </x-slot>
                </x-shop::dropdown>
            </div>

            <a href="{{ route('shop.checkout.cart.index') }}" class="relative text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-cart text-2xl"></span>
                <span class="absolute -top-2 -right-2 bg-spotify-green text-black text-[10px] font-bold px-1.5 py-0.5 rounded-full">
                    {{ cart()->getCart()?->items_count ?? 0 }}
                </span>
            </a>

            @guest('customer')
                <div class="flex items-center gap-8">
                    <a href="{{ route('shop.customer.register.index') }}" class="text-spotify-text-gray hover:text-white font-bold transition-colors">@lang('shop::app.components.layouts.header.sign-up')</a>
                    <a href="{{ route('shop.customer.session.index') }}" class="bg-white text-black px-8 py-3 rounded-full font-bold hover:scale-105 transition-transform">@lang('shop::app.components.layouts.header.sign-in')</a>
                </div>
            @endguest

            @auth('customer')
                <div class="flex items-center gap-4">
                    <a href="{{ route('shop.customer.profile.index') }}">
                        <div class="w-10 h-10 bg-spotify-card rounded-full flex items-center justify-center text-white border-2 border-spotify-hover hover:border-spotify-text-gray cursor-pointer transition-colors overflow-hidden">
                            @if (auth()->guard('customer')->user()->image)
                                <img src="{{ auth()->guard('customer')->user()->image_url }}" class="w-full h-full object-cover">
                            @else
                                <span class="icon-users text-xl"></span>
                            @endif
                        </div>
                    </a>
                </div>
            @endauth
        </div>
    </div>
</header>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-currency-switcher-template"
    >
        <div class="my-2.5 grid gap-1 overflow-auto max-md:my-0 sm:max-h-[500px]">
            <span
                class="cursor-pointer px-5 py-2 text-base text-white hover:bg-spotify-hover"
                v-for="currency in currencies"
                :class="{'bg-spotify-hover': currency.code == '{{ core()->getCurrentCurrencyCode() }}'}"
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
        <div class="my-2.5 grid gap-1 overflow-auto max-md:my-0 sm:max-h-[500px]">
            <span
                class="flex cursor-pointer items-center gap-2.5 px-5 py-2 text-base text-white hover:bg-spotify-hover"
                :class="{'bg-spotify-hover': locale.code == '{{ app()->getLocale() }}'}"
                v-for="locale in locales"
                @click="change(locale)"
            >
                <img
                    :src="locale.logo_url || '{{ bagisto_asset('images/default-language.svg') }}'"
                    width="24"
                    height="16"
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
@endPushOnce

{!! view_render_event('bagisto.shop.layout.header.after') !!}
