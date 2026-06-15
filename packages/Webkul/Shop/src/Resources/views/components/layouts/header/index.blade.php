{!! view_render_event('bagisto.shop.layout.header.before') !!}

@if(core()->getCurrentChannel()->locales()->count() > 1 || core()->getCurrentChannel()->currencies()->count() > 1 )
    <div class="max-lg:hidden">
        <x-shop::layouts.header.desktop.top />
    </div>
@endif

<header class="sticky top-0 z-10 bg-spotify-surface/80 backdrop-blur-md max-lg:shadow-none">
    <v-header-switcher>
        <!-- Desktop Header Shimmer -->
        <div class="flex flex-wrap max-lg:hidden">
            <div class="flex min-h-[64px] w-full justify-between px-8 max-1180:px-8">
                <!-- Left Navigation Section -->
                <div class="flex items-center gap-x-4 max-[1180px]:gap-x-5">
                    <!-- Navigation Buttons Shimmer -->
                    <div class="flex items-center gap-2">
                        <span class="shimmer-dark block h-8 w-8 rounded-full"></span>
                        <span class="shimmer-dark block h-8 w-8 rounded-full"></span>
                    </div>
                </div>

                <!-- Right Navigation Section -->
                <div class="flex items-center gap-x-4">
                    <!-- Right Navigation Icons Shimmer -->
                    <div class="flex gap-x-4">
                        <span class="shimmer-dark h-8 w-8 rounded-full"></span>
                        <span class="shimmer-dark h-8 w-8 rounded-full"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Header Shimmer -->
        <div class="flex flex-wrap gap-4 px-4 pb-4 pt-6 lg:hidden bg-spotify-surface">
            <div class="flex w-full items-center justify-between">
                <!-- Left Navigation -->
                <div class="flex items-center gap-x-1.5">
                    <span class="shimmer-dark block h-6 w-6 rounded"></span>
                    <span class="shimmer-dark block h-8 w-24 rounded"></span>
                </div>

                <!-- Right Navigation Icons -->
                <div class="flex items-center gap-x-4">
                    <span class="shimmer-dark block h-6 w-6 rounded-full"></span>
                    <span class="shimmer-dark block h-6 w-6 rounded-full"></span>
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
