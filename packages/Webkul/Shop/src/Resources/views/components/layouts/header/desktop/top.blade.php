{!! view_render_event('bagisto.shop.components.layouts.header.desktop.top.before') !!}

<v-topbar>
    <!-- Shimmer Effect -->
    <div class="flex items-center gap-4">
        <span class="shimmer-dark h-6 w-12 rounded-full"></span>
        <span class="shimmer-dark h-6 w-12 rounded-full"></span>
    </div>
</v-topbar>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.top.after') !!}

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-topbar-template"
    >
        <div class="flex items-center gap-4">
            <!-- Currency Switcher -->
            <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
                <x-slot:toggle>
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-spotify-card border border-white/5 text-xs font-bold text-white hover:bg-spotify-hover transition-all cursor-pointer">
                        <span v-pre>{{ core()->getCurrentCurrencyCode() }}</span>
                        <span class="icon-arrow-down" role="presentation"></span>
                    </div>
                </x-slot>

                <x-slot:content class="!p-0 bg-spotify-hover border-white/10">
                    <v-currency-switcher></v-currency-switcher>
                </x-slot>
            </x-shop::dropdown>

            <!-- Locales Switcher -->
            <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
                <x-slot:toggle>
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-spotify-card border border-white/5 text-xs font-bold text-white hover:bg-spotify-hover transition-all cursor-pointer">
                        <img
                            src="{{ ! empty(core()->getCurrentLocale()->logo_url)
                                    ? core()->getCurrentLocale()->logo_url
                                    : bagisto_asset('images/default-language.svg')
                                }}"
                            class="w-4 h-3 object-cover"
                            alt="Locale"
                        />
                        <span v-pre>{{ core()->getCurrentLocale()->code }}</span>
                        <span class="icon-arrow-down" role="presentation"></span>
                    </div>
                </x-slot>
            
                <x-slot:content class="!p-0 bg-spotify-hover border-white/10">
                    <v-locale-switcher></v-locale-switcher>
                </x-slot>
            </x-shop::dropdown>
        </div>
    </script>

    <script
        type="text/x-template"
        id="v-currency-switcher-template"
    >
        <div class="py-1 min-w-[120px]">
            <span
                class="flex items-center px-4 py-2 text-sm text-spotify-text-gray hover:text-white hover:bg-white/10 cursor-pointer transition-colors"
                v-for="currency in currencies"
                :class="{'text-white bg-white/10': currency.code == '{{ core()->getCurrentCurrencyCode() }}'}"
                @click="change(currency)"
            >
                @{{ currency.code }} (@{{ currency.symbol }})
            </span>
        </div>
    </script>

    <script
        type="text/x-template"
        id="v-locale-switcher-template"
    >
        <div class="py-1 min-w-[150px]">
            <span
                class="flex items-center gap-3 px-4 py-2 text-sm text-spotify-text-gray hover:text-white hover:bg-white/10 cursor-pointer transition-colors"
                :class="{'text-white bg-white/10': locale.code == '{{ app()->getLocale() }}'}"
                v-for="locale in locales"
                @click="change(locale)"                  
            >
                <img
                    :src="locale.logo_url || '{{ bagisto_asset('images/default-language.svg') }}'"
                    class="w-5 h-3.5 object-cover"
                />

                @{{ locale.name }}
            </span>
        </div>
    </script>

    <script type="module">
        app.component('v-topbar', {
            template: '#v-topbar-template',

            data() {
                return {
                    localeToggler: '',

                    currencyToggler: '',
                };
            },
        });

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