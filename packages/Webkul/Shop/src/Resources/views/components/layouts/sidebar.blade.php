<div class="flex flex-col h-full bg-spotify-black p-2 gap-2">
    <!-- Home and Search -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-hamburger text-2xl"></span>
            <span class="font-bold">Home</span>
        </a>
        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-search text-2xl"></span>
            <span class="font-bold">Search</span>
        </a>
    </div>

    <!-- Library / Categories -->
    <div class="bg-spotify-surface rounded-lg p-4 flex-1 flex flex-col gap-4 overflow-hidden">
        <div class="flex items-center gap-4 text-spotify-text-gray">
            <span class="icon-listing text-2xl"></span>
            <span class="font-bold uppercase text-xs tracking-widest">Your Categories</span>
        </div>

        <v-sidebar-categories>
            <div class="flex flex-col gap-2 mt-2">
                @for ($i = 0; $i < 5; $i++)
                    <div class="shimmer h-8 w-full rounded"></div>
                @endfor
            </div>
        </v-sidebar-categories>
    </div>
</div>

@pushOnce('scripts')
    <script type="text/x-template" id="v-sidebar-categories-template">
        <div class="flex flex-col gap-2 mt-2 overflow-y-auto journal-scroll">
            <div v-if="isLoading" class="flex flex-col gap-2">
                <div v-for="i in 5" class="shimmer h-8 w-full rounded"></div>
            </div>

            <template v-else>
                <a
                    v-for="category in categories"
                    :key="category.id"
                    :href="category.url"
                    class="flex items-center p-2 rounded-md hover:bg-spotify-hover text-spotify-text-gray hover:text-white transition-all group"
                >
                    <div class="flex flex-col">
                        <span class="text-sm font-medium">@{{ category.name }}</span>
                    </div>
                </a>
            </template>
        </div>
    </script>

    <script type="module">
        app.component('v-sidebar-categories', {
            template: '#v-sidebar-categories-template',

            data() {
                return {
                    isLoading: true,
                    categories: [],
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
                },
            },
        });
    </script>
@endPushOnce
