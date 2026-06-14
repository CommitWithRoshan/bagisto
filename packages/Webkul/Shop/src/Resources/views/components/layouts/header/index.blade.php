{!! view_render_event('bagisto.shop.layout.header.before') !!}

<header class="sticky top-0 z-10 bg-spotify-surface/80 backdrop-blur-md">
    <v-header-switcher>
        <!-- Desktop Header Shimmer -->
        <div class="flex flex-wrap max-lg:hidden">
            <div class="flex min-h-[64px] w-full justify-between items-center px-8">
                <!-- Left Navigation Section -->
                <div class="flex items-center gap-x-4">
                    <span class="shimmer-dark block h-8 w-8 rounded-full"></span>
                    <span class="shimmer-dark block h-8 w-8 rounded-full"></span>
                </div>

                <!-- Right Navigation Section -->
                <div class="flex items-center gap-x-4">
                    <span class="shimmer-dark block h-10 w-64 rounded-full"></span>
                    <span class="shimmer-dark block h-8 w-8 rounded-full"></span>
                    <span class="shimmer-dark block h-8 w-8 rounded-full"></span>
                </div>
            </div>
        </div>

        <!-- Mobile Header Shimmer -->
        <div class="flex flex-wrap gap-4 px-4 pb-4 pt-6 lg:hidden">
            <div class="flex w-full items-center justify-between">
                <div class="flex items-center gap-x-1.5">
                    <span class="shimmer-dark block h-6 w-6 rounded"></span>
                    <span class="shimmer-dark block h-[29px] w-[131px] rounded"></span>
                </div>

                <div class="flex items-center gap-x-5">
                    <span class="shimmer-dark block h-6 w-6 rounded"></span>
                    <span class="shimmer-dark block h-6 w-6 rounded"></span>
                </div>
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

        app.component('v-desktop-header', {
            template: '#v-desktop-header-template'
        });

        app.component('v-mobile-header', {
            template: '#v-mobile-header-template'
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
