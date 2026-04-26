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

    <body class="bg-spotify-black antialiased">
        {!! view_render_event('bagisto.shop.layout.body.before') !!}

        <a
            href="#main"
            class="skip-to-main-content-link"
        >
            Skip to main content
        </a>

        <!-- Built With Bagisto -->
        <div id="app" class="flex h-screen flex-col overflow-hidden">
            <!-- Flash Message Blade Component -->
            <x-shop::flash-group />

            <!-- Confirm Modal Blade Component -->
            <x-shop::modal.confirm />

            <div class="flex flex-1 overflow-hidden p-2 gap-2">
                <!-- Sidebar Component -->
                <x-shop::layouts.sidebar />

                <!-- Main Viewport -->
                <div class="relative flex flex-1 flex-col overflow-hidden rounded-lg bg-spotify-surface">
                    <!-- Page Header Blade Component -->
                    @if ($hasHeader)
                        <x-shop::layouts.header />
                    @endif

                    @if(
                        core()->getConfigData('general.gdpr.settings.enabled')
                        && core()->getConfigData('general.gdpr.cookie.enabled')
                    )
                        <x-shop::layouts.cookie />
                    @endif

                    <!-- Page Content -->
                    <main id="main" class="flex-1 overflow-y-auto spotify-scroll">
                        {!! view_render_event('bagisto.shop.layout.content.before') !!}

                        {{ $slot }}

                        <div class="p-8">
                            <x-shop::layouts.footer.content />

                            <div class="mt-12 border-t border-spotify-hover pt-6 flex justify-between text-spotify-text-gray text-xs">
                                <p>
                                    @if (core()->getConfigData('general.content.footer.copyright_content'))
                                        {!! core()->getConfigData('general.content.footer.copyright_content') !!}
                                    @else
                                        @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
                                    @endif
                                </p>
                                <div class="flex gap-4">
                                    <a href="#" class="hover:text-white">Legal</a>
                                    <a href="#" class="hover:text-white">Privacy Center</a>
                                    <a href="#" class="hover:text-white">Cookies</a>
                                </div>
                            </div>
                        </div>

                        {!! view_render_event('bagisto.shop.layout.content.after') !!}

                        <!-- Page Services Blade Component -->
                        @if ($hasFeature)
                            <div class="p-8">
                                <x-shop::layouts.services />
                            </div>
                        @endif
                    </main>
                </div>
            </div>

            <!-- Page Footer Blade Component (Playback Bar) -->
            @if ($hasFooter)
                <x-shop::layouts.footer />
            @endif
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
