<div
    class="flex flex-col gap-2 p-2 w-[350px] max-md:hidden h-full bg-spotify-black"
    {{ $attributes }}
>
    <!-- Top Navigation -->
    <div class="bg-spotify-surface rounded-lg p-3">
        <div class="mb-5 px-3 pt-2">
            <a
                href="{{ route('shop.home.index') }}"
                aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.bagisto')"
            >
                <img
                    src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                    width="100"
                    height="25"
                    alt="{{ config('app.name') }}"
                    class="brightness-0 invert"
                >
            </a>
        </div>

        <nav class="flex flex-col gap-4 px-3">
            <a
                href="{{ route('shop.home.index') }}"
                class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors duration-300 font-bold"
            >
                <span class="icon-heart-fill text-2xl"></span>
                @lang('shop::app.customers.account.home')
            </a>

            <a
                href="{{ route('shop.search.index') }}"
                class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors duration-300 font-bold"
            >
                <span class="icon-search text-2xl"></span>
                @lang('shop::app.components.layouts.header.desktop.bottom.search')
            </a>
        </nav>
    </div>

    <!-- Category Library -->
    <div class="bg-spotify-surface rounded-lg p-3 flex-grow overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-3 py-2 text-spotify-text-gray">
            <div class="flex items-center gap-3">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">@lang('shop::app.sidebar.your-library')</span>
            </div>
            <button class="hover:text-white transition-colors">
                <span class="icon-plus text-xl"></span>
            </button>
        </div>

        <div class="mt-4 overflow-y-auto spotify-scroll flex-grow">
            <v-sidebar-categories></v-sidebar-categories>
        </div>
    </div>
</div>

@pushOnce('scripts')
    <script type="text/x-template" id="v-sidebar-categories-template">
        <div class="flex flex-col gap-1">
            <div
                v-if="isLoading"
                v-for="i in 5"
                class="flex items-center gap-3 p-2"
            >
                <div class="w-12 h-12 rounded-md shimmer-dark"></div>
                <div class="flex flex-col gap-2">
                    <div class="w-24 h-4 rounded shimmer-dark"></div>
                    <div class="w-16 h-3 rounded shimmer-dark"></div>
                </div>
            </div>

            <a
                v-else
                v-for="category in categories"
                :href="category.url"
                class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group"
            >
                <div class="w-12 h-12 rounded-md bg-spotify-card flex items-center justify-center overflow-hidden shrink-0">
                    <img
                        v-if="category.logo_url"
                        :src="category.logo_url"
                        :alt="category.name"
                        class="w-full h-full object-cover"
                    >
                    <span v-else class="icon-product text-2xl text-spotify-text-gray"></span>
                </div>

                <div class="flex flex-col overflow-hidden">
                    <span class="font-medium text-white truncate">@{{ category.name }}</span>
                    <span class="text-sm text-spotify-text-gray">@lang('shop::app.sidebar.category')</span>
                </div>
            </a>
        </div>
    </script>

    <script type="module">
        app.component('v-sidebar-categories', {
            template: '#v-sidebar-categories-template',

            data() {
                return {
                    isLoading: true,
                    categories: []
                }
            },

            mounted() {
                this.getCategories();
            },

            methods: {
                getCategories() {
                    this.$axios.get("{{ route('shop.api.categories.tree') }}")
                        .then(response => {
                            this.isLoading = false;
                            this.categories = response.data.data;
                        })
                        .catch(error => {
                            console.log(error);
                        });
                }
            }
        });
    </script>
@endPushOnce
