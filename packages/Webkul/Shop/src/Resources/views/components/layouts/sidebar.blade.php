<div class="flex w-[280px] flex-col gap-2 max-lg:hidden">
    <!-- Top Navigation Panel -->
    <div class="rounded-lg bg-spotify-surface p-3">
        <ul class="grid gap-2">
            <li>
                <a
                    href="{{ route('shop.home.index') }}"
                    class="flex items-center gap-5 px-3 py-2 text-spotify-text-gray transition-colors hover:text-white"
                >
                    <span class="text-2xl icon-listing"></span>
                    <span class="text-sm font-bold">Home</span>
                </a>
            </li>

            <li>
                <a
                    href="{{ route('shop.search.index') }}"
                    class="flex items-center gap-5 px-3 py-2 text-spotify-text-gray transition-colors hover:text-white"
                >
                    <span class="text-2xl icon-search"></span>
                    <span class="text-sm font-bold">Search</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Library/Categories Panel -->
    <div class="flex-1 overflow-hidden rounded-lg bg-spotify-surface p-3">
        <div class="flex items-center justify-between px-3 py-2 mb-2">
            <div class="flex items-center gap-2 text-spotify-text-gray transition-colors hover:text-white">
                <span class="text-2xl icon-grid-view"></span>
                <span class="text-sm font-bold">Your Library</span>
            </div>

            <button class="text-spotify-text-gray hover:text-white">
                <span class="text-xl icon-plus"></span>
            </button>
        </div>

        <!-- Categories List -->
        <div class="h-[calc(100vh-280px)] overflow-y-auto spotify-scroll">
            <v-sidebar-categories></v-sidebar-categories>
        </div>
    </div>
</div>

@pushOnce('scripts')
    <script type="text/x-template" id="v-sidebar-categories-template">
        <div class="grid gap-1">
            <div v-if="isLoading" class="grid gap-2 p-3">
                <span class="shimmer h-10 w-full rounded" v-for="i in 5"></span>
            </div>

            <template v-else>
                <div
                    v-for="category in categories"
                    :key="category.id"
                    class="group flex items-center gap-3 rounded-md p-2 transition-colors hover:bg-spotify-hover"
                >
                    <div class="h-12 w-12 flex-shrink-0 overflow-hidden rounded bg-spotify-card">
                        <img
                            :src="category.logo_url || '{{ bagisto_asset('images/logo.svg') }}'"
                            :alt="category.name"
                            class="h-full w-full object-cover opacity-80 group-hover:opacity-100"
                        >
                    </div>

                    <div class="flex flex-1 flex-col overflow-hidden">
                        <a :href="category.url" class="truncate text-sm font-medium text-white">
                            @{{ category.name }}
                        </a>
                        <span class="truncate text-xs text-spotify-text-gray">Category</span>
                    </div>
                </div>
            </template>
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
                            this.isLoading = false;
                            this.categories = response.data.data;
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
