@props([
    'hasHeader'  => true,
    'hasFeature' => true,
    'hasFooter'  => true,
])

<!DOCTYPE html>

<html
    lang="{{ app()->getLocale() }}"
    dir="{{ core()->getCurrentLocale()->direction }}"
>
    <head>

        {!! view_render_event('bagisto.shop.layout.head.before') !!}

        <title>{{ $title ?? '' }}</title>

        <meta charset="UTF-8">

        <meta
            http-equiv="X-UA-Compatible"
            content="IE=edge"
        >
        <meta
            http-equiv="content-language"
            content="{{ app()->getLocale() }}"
        >

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1"
        >
        <meta
            name="base-url"
            content="{{ url()->to('/') }}"
        >
        <meta
            name="currency"
            content="{{ core()->getCurrentCurrency()->toJson() }}"
        >
        <meta 
            name="generator" 
            content="Bagisto"
        >

        @stack('meta')

        <link
            rel="icon"
            sizes="16x16"
            href="{{ core()->getCurrentChannel()->favicon_url ?? bagisto_asset('images/favicon.ico') }}"
        />

        @bagistoVite(['src/Resources/assets/css/app.css', 'src/Resources/assets/js/app.js'])

        <link
            rel="preconnect"
            href="https://fonts.googleapis.com"
            crossorigin
        />

        <link
            rel="preconnect"
            href="https://fonts.gstatic.com"
            crossorigin
        />

        <link
            rel="preload" as="style"
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap"
        />

        <link
            rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap"
        />

        @stack('styles')

        <style>
            {!! core()->getConfigData('general.content.custom_scripts.custom_css') !!}
        </style>

        @if(core()->getConfigData('general.content.speculation_rules.enabled'))
            <script type="speculationrules">
                @json(core()->getSpeculationRules(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            </script>
        @endif

        {!! view_render_event('bagisto.shop.layout.head.after') !!}

    </head>

    <body>
        {!! view_render_event('bagisto.shop.layout.body.before') !!}

        <a
            href="#main"
            class="skip-to-main-content-link"
        >
            Skip to main content
        </a>

        <!-- Built With Bagisto -->
        <div id="app" class="h-screen flex flex-col overflow-hidden">
            <!-- Flash Message Blade Component -->
            <x-shop::flash-group />

            <!-- Confirm Modal Blade Component -->
            <x-shop::modal.confirm />

            @if(
                core()->getConfigData('general.gdpr.settings.enabled')
                && core()->getConfigData('general.gdpr.cookie.enabled')
            )
                <x-shop::layouts.cookie />
            @endif

            <div class="flex flex-1 overflow-hidden">
                <!-- Sidebar -->
                <x-shop::layouts.sidebar />

                <div class="flex-1 flex flex-col min-w-0 bg-spotify-black overflow-hidden relative">
                    <!-- Page Header Blade Component -->
                    @if ($hasHeader)
                        <x-shop::layouts.header />
                    @endif

                    {!! view_render_event('bagisto.shop.layout.content.before') !!}

                    <!-- Page Content Blade Component -->
                    <main id="main" class="flex-1 overflow-y-auto spotify-scroll bg-spotify-surface m-2 rounded-lg relative">
                        {{ $slot }}

                        <!-- Page Services Blade Component -->
                        @if ($hasFeature)
                            <x-shop::layouts.services />
                        @endif

                        <!-- Page Footer Blade Component -->
                        @if ($hasFooter)
                            <x-shop::layouts.footer />
                        @endif
                    </main>

                    {!! view_render_event('bagisto.shop.layout.content.after') !!}
                </div>
            </div>

            <!-- Playback Bar (Persistent Footer) -->
            <div class="h-[90px] bg-spotify-black border-t border-white/5 flex items-center px-4">
                <div class="flex items-center w-full justify-between">
                    <!-- Product Info Placeholder -->
                    <div class="flex items-center gap-4 w-[30%]">
                        <div class="w-14 h-14 bg-spotify-card rounded-md shrink-0 flex items-center justify-center">
                            <span class="icon-product text-2xl text-spotify-text-gray"></span>
                        </div>
                        <div class="flex flex-col overflow-hidden">
                            <div class="h-4 w-32 bg-spotify-card rounded animate-pulse"></div>
                            <div class="h-3 w-20 bg-spotify-card rounded mt-2 animate-pulse"></div>
                        </div>
                    </div>

                    <!-- Media Controls Placeholder -->
                    <div class="flex flex-col items-center gap-2 max-w-[40%] w-full">
                        <div class="flex items-center gap-6">
                            <span class="icon-compare text-spotify-text-gray hover:text-white cursor-pointer transition-colors"></span>
                            <span class="icon-arrow-left-stylish text-spotify-text-gray hover:text-white cursor-pointer transition-colors"></span>
                            <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center cursor-pointer hover:scale-105 transition-transform">
                                <span class="icon-arrow-right text-spotify-black text-xs ml-0.5"></span>
                            </div>
                            <span class="icon-arrow-right-stylish text-spotify-text-gray hover:text-white cursor-pointer transition-colors"></span>
                            <span class="icon-heart text-spotify-text-gray hover:text-white cursor-pointer transition-colors"></span>
                        </div>
                        <div class="w-full flex items-center gap-2">
                            <span class="text-[10px] text-spotify-text-gray">0:00</span>
                            <div class="flex-1 h-1 bg-spotify-hover rounded-full overflow-hidden">
                                <div class="w-1/3 h-full bg-white hover:bg-spotify-green transition-colors"></div>
                            </div>
                            <span class="text-[10px] text-spotify-text-gray">3:45</span>
                        </div>
                    </div>

                    <!-- Volume/Extra Placeholder -->
                    <div class="flex items-center justify-end gap-3 w-[30%]">
                        <span class="icon-listing text-spotify-text-gray hover:text-white cursor-pointer transition-colors"></span>
                        <div class="flex items-center gap-2 w-32">
                            <span class="icon-toast-info text-spotify-text-gray hover:text-white cursor-pointer transition-colors"></span>
                            <div class="flex-1 h-1 bg-spotify-hover rounded-full">
                                <div class="w-2/3 h-full bg-white hover:bg-spotify-green transition-colors"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {!! view_render_event('bagisto.shop.layout.body.after') !!}

        @stack('scripts')

        {!! view_render_event('bagisto.shop.layout.vue-app-mount.before') !!}
        <script>
            /**
             * Load event, the purpose of using the event is to mount the application
             * after all of our `Vue` components which is present in blade file have
             * been registered in the app. No matter what `app.mount()` should be
             * called in the last.
             */
            window.addEventListener("load", function (event) {
                app.mount("#app");
            });
        </script>

        {!! view_render_event('bagisto.shop.layout.vue-app-mount.after') !!}

        <script type="text/javascript">
            {!! core()->getConfigData('general.content.custom_scripts.custom_javascript') !!}
        </script>
    </body>
</html>
