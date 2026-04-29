<aside class="flex flex-col w-[350px] gap-2 max-lg:hidden">
    <!-- Home and Search Navigation -->
    <div class="bg-spotify-surface rounded-lg p-4">
        <ul class="grid gap-4">
            <li>
                <a
                    href="{{ route('shop.home.index') }}"
                    class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-all font-bold"
                >
                    <span class="icon-listing text-2xl"></span>
                    @lang('shop::app.components.layouts.header.home')
                </a>
            </li>

            <li>
                <a
                    href="#"
                    class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-all font-bold"
                >
                    <span class="icon-search text-2xl"></span>
                    @lang('shop::app.components.layouts.header.search')
                </a>
            </li>
        </ul>
    </div>

    <!-- Your Library / Categories -->
    <div class="flex-1 bg-spotify-surface rounded-lg p-4 overflow-hidden flex flex-col">
        <div class="flex items-center justify-between mb-4 px-2">
            <div class="flex items-center gap-3 text-spotify-text-gray hover:text-white transition-all cursor-pointer font-bold">
                <span class="icon-grid-view text-2xl"></span>
                <span>@lang('shop::app.components.categories.sidebar.categories')</span>
            </div>

            <span class="icon-plus text-spotify-text-gray hover:text-white transition-all cursor-pointer text-xl"></span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll px-2">
            <v-sidebar-categories></v-sidebar-categories>
        </div>
    </div>
</aside>

@pushOnce('scripts')
    <script type="text/x-template" id="v-sidebar-categories-template">
        <div class="grid gap-2">
            <div
                v-for="category in categories"
                :key="category.id"
                class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-all cursor-pointer group"
            >
                <div class="w-12 h-12 bg-spotify-card rounded overflow-hidden flex-shrink-0">
                    <img
                        v-if="category.logo_url"
                        :src="category.logo_url"
                        :alt="category.name"
                        class="w-full h-full object-cover"
                    >
                    <div v-else class="w-full h-full flex items-center justify-center bg-zinc-800">
                        <span class="icon-product text-zinc-600 text-xl"></span>
                    </div>
                </div>

                <div class="flex-1 min-w-0">
                    <p class="text-white font-medium truncate">@{{ category.name }}</p>
                    <p class="text-spotify-text-gray text-xs truncate">@{{ category.display_mode }}</p>
                </div>
            </div>
        </div>
    </script>

    <script type="module">
        app.component('v-sidebar-categories', {
            template: '#v-sidebar-categories-template',

            data() {
                return {
                    categories: []
                }
            },

            mounted() {
                this.getCategories();
            },

            methods: {
                getCategories() {
                    this.$axios.get("{{ route('shop.api.categories.index', ['type' => 'tree']) }}")
                        .then(response => {
                            this.categories = response.data.data;
                        })
                        .catch(error => {
                            console.error(error);
                        });
                }
            }
        });
    </script>
@endPushOnce
