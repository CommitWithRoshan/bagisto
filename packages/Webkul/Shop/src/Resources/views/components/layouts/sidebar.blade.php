<div class="flex flex-col gap-2 w-[280px] h-full p-2 bg-black max-lg:hidden">
    <!-- Navigation -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors font-bold"
        >
            <span class="icon-grid-view text-2xl"></span>
            @lang('shop::app.components.layouts.header.desktop.bottom.home')
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors font-bold"
        >
            <span class="icon-search text-2xl"></span>
            @lang('shop::app.components.layouts.header.desktop.bottom.search')
        </a>
    </div>

    <!-- Library / Categories -->
    <div class="bg-spotify-surface rounded-lg flex-1 flex flex-col overflow-hidden">
        <div class="p-4 flex items-center justify-between text-spotify-text-gray">
            <div class="flex items-center gap-4 font-bold">
                <span class="icon-listing text-2xl"></span>
                @lang('shop::app.components.layouts.header.desktop.bottom.categories')
            </div>

            <span class="icon-plus hover:text-white cursor-pointer transition-colors text-xl"></span>
        </div>

        <v-sidebar-categories>
            <div class="px-2 py-2">
                <div class="shimmer h-12 w-full mb-2 rounded-md"></div>
                <div class="shimmer h-12 w-full mb-2 rounded-md"></div>
                <div class="shimmer h-12 w-full mb-2 rounded-md"></div>
            </div>
        </v-sidebar-categories>
    </div>
</div>

@pushOnce('scripts')
    <script type="text/x-template" id="v-sidebar-categories-template">
        <div class="flex-1 overflow-y-auto px-2 pb-4 spotify-scroll">
            <div v-if="isLoading">
                <div v-for="i in 6" :key="i" class="shimmer h-12 w-full mb-2 rounded-md"></div>
            </div>

            <div v-else class="flex flex-col gap-1">
                <a
                    v-for="category in categories"
                    :key="category.id"
                    :href="category.url"
                    class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover group transition-colors"
                >
                    <div class="w-12 h-12 rounded bg-spotify-card flex flex-shrink-0 items-center justify-center overflow-hidden">
                        <img
                            v-if="category.image"
                            :src="category.image"
                            class="w-full h-full object-cover"
                            :alt="category.name"
                        >
                        <span v-else class="icon-product text-spotify-text-gray text-xl"></span>
                    </div>

                    <div class="flex flex-col overflow-hidden">
                        <span class="text-white font-medium truncate">@{{ category.name }}</span>
                        <span class="text-spotify-text-gray text-sm truncate">Category</span>
                    </div>
                </a>
            </div>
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
                    const stored = localStorage.getItem('categories');

                    if (stored) {
                        this.categories = JSON.parse(stored);
                        this.isLoading = false;

                        return;
                    }

                    this.$axios.get("{{ route('shop.api.categories.tree') }}")
                        .then(response => {
                            this.categories = response.data.data;
                            this.isLoading = false;
                            localStorage.setItem('categories', JSON.stringify(this.categories));
                        })
                        .catch(error => {
                            console.error(error);
                            this.isLoading = false;
                        });
                }
            }
        });
    </script>
@endPushOnce
