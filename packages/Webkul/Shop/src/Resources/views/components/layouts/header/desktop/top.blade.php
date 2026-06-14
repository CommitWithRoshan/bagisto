{!! view_render_event('bagisto.shop.components.layouts.header.desktop.top.before') !!}

<v-topbar>
    <div class="flex items-center gap-x-4">
        <span class="shimmer-dark h-6 w-12 rounded"></span>
        <span class="shimmer-dark h-6 w-14 rounded"></span>
    </div>
</v-topbar>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.top.after') !!}

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-topbar-template"
    >
        <div class="flex items-center gap-x-2">
            <!-- Currency Switcher -->
            <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'left' : 'right' }}">
                <x-slot:toggle>
                    <div class="flex cursor-pointer items-center gap-1 text-sm text-spotify-text-gray hover:text-white transition-colors" role="button">
                        <span v-pre>{{ core()->getCurrentCurrencyCode() }}</span>
                        <span class="icon-arrow-down text-lg"></span>
                    </div>
                </x-slot>

                <x-slot:content class="bg-spotify-card border-white/10 !p-0">
                    <v-currency-switcher></v-currency-switcher>
                </x-slot>
            </x-shop::dropdown>

            <span class="w-px h-3 bg-white/10 mx-1"></span>

            <!-- Locales Switcher -->
            <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
                <x-slot:toggle>
                    <div class="flex cursor-pointer items-center gap-1 text-sm text-spotify-text-gray hover:text-white transition-colors" role="button">
                        <span v-pre>{{ strtoupper(app()->getLocale()) }}</span>
                        <span class="icon-arrow-down text-lg"></span>
                    </div>
                </x-slot>
            
                <x-slot:content class="bg-spotify-card border-white/10 !p-0">
                    <v-locale-switcher></v-locale-switcher>
                </x-slot>
            </x-shop::dropdown>
        </div>
    </script>

    <script
        type="text/x-template"
        id="v-currency-switcher-template"
    >
        <div class="grid gap-1 p-1 min-w-[100px]">
            <span
                class="cursor-pointer px-3 py-2 text-sm text-spotify-text-gray hover:text-white hover:bg-spotify-hover rounded transition-colors"
                v-for="currency in currencies"
                :class="{'text-white bg-spotify-hover': currency.code == '{{ core()->getCurrentCurrencyCode() }}'}"
                @click="change(currency)"
            >
                @{{ currency.code }}
            </span>
        </div>
    </script>

    <script
        type="text/x-template"
        id="v-locale-switcher-template"
    >
        <div class="grid gap-1 p-1 min-w-[120px]">
            <span
                class="flex cursor-pointer items-center gap-2 px-3 py-2 text-sm text-spotify-text-gray hover:text-white hover:bg-spotify-hover rounded transition-colors"
                :class="{'text-white bg-spotify-hover': locale.code == '{{ app()->getLocale() }}'}"
                v-for="locale in locales"
                @click="change(locale)"                  
            >
                @{{ locale.name }}
            </span>
        </div>
    </script>

    <script type="module">
        app.component('v-topbar', {
            template: '#v-topbar-template',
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
