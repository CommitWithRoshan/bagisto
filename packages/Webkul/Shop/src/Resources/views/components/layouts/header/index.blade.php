{!! view_render_event('bagisto.shop.layout.header.before') !!}

<header class="sticky top-0 z-20 bg-spotify-surface/80 backdrop-blur-md">
    <v-header-switcher>
        <!-- Header Shimmer -->
        <div class="flex items-center justify-between px-6 py-4">
            <div class="flex items-center gap-4">
                <div class="shimmer h-8 w-8 rounded-full"></div>
                <div class="shimmer h-8 w-8 rounded-full"></div>
            </div>

            <div class="flex-1 max-w-lg mx-4">
                <div class="shimmer h-12 w-full rounded-full"></div>
            </div>

            <div class="flex items-center gap-4">
                <div class="shimmer h-8 w-24 rounded-full"></div>
                <div class="shimmer h-10 w-10 rounded-full"></div>
            </div>
        </div>
    </v-header-switcher>
</header>

{!! view_render_event('bagisto.shop.layout.header.after') !!}

@pushOnce('scripts')
    <script 
        type="text/x-template" 
        id="v-header-switcher-template"
    >
        <v-desktop-header v-if="isDesktop"></v-desktop-header>
        
        <v-mobile-header v-else></v-mobile-header>
    </script>

    <script type="module">
        app.component('v-header-switcher', {
            template: '#v-header-switcher-template',

            data() {
                return {
                    isDesktop: window.innerWidth >= 1024
                }
            },

            mounted() {
                this.media = window.matchMedia('(min-width: 1024px)');

                this.media.addEventListener('change', this.handleMedia);
            },

            beforeUnmount() {
                this.media.removeEventListener('change', this.handleMedia);
            },

            methods: {
                handleMedia(e) {
                    this.isDesktop = e.matches;
                }
            }
        });
    </script>

    <script 
        type="text/x-template" 
        id="v-desktop-header-template"
    >
        <x-shop::layouts.header.desktop />
    </script>

    <script 
        type="text/x-template" 
        id="v-mobile-header-template"
    >
        <x-shop::layouts.header.mobile />
    </script>
@endPushOnce
