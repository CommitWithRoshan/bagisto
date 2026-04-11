<div class="flex h-full w-[280px] flex-col gap-2 bg-spotify-black p-2 max-lg:hidden">
    <!-- Home and Search -->
    <div class="flex flex-col gap-y-4 rounded-lg bg-spotify-surface p-5">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray transition-colors duration-200 hover:text-white"
        >
            <span class="text-2xl icon-hamburger"></span>
            <span class="text-base font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.home')</span>
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray transition-colors duration-200 hover:text-white"
        >
            <span class="text-2xl icon-search"></span>
            <span class="text-base font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.search')</span>
        </a>
    </div>

    <!-- Library / Categories -->
    <div class="flex flex-1 flex-col overflow-hidden rounded-lg bg-spotify-surface">
        <div class="flex items-center justify-between p-5">
            <div class="flex items-center gap-4 text-spotify-text-gray">
                <span class="text-2xl icon-listing"></span>
                <span class="text-base font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.categories')</span>
            </div>

            <button class="text-spotify-text-gray hover:text-white">
                <span class="text-2xl icon-plus"></span>
            </button>
        </div>

        <!-- Category List -->
        <div class="flex-1 overflow-y-auto px-2 pb-4 scrollbar-hide">
            <v-sidebar-categories>
                <div class="flex flex-col gap-2">
                    @foreach (range(1, 5) as $i)
                        <div class="flex items-center gap-3 rounded-md p-2">
                            <div class="shimmer h-12 w-12 rounded-md"></div>
                            <div class="flex flex-col gap-2">
                                <div class="shimmer h-4 w-24 rounded"></div>
                                <div class="shimmer h-3 w-16 rounded"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </v-sidebar-categories>
        </div>
    </div>
</div>

@pushOnce('scripts')
    <script type="text/x-template" id="v-sidebar-categories-template">
        <div class="flex flex-col gap-1">
            <div
                v-for="category in categories"
                :key="category.id"
                class="group flex cursor-pointer items-center gap-3 rounded-md p-2 transition-colors duration-200 hover:bg-spotify-hover"
            >
                <a :href="category.url" class="flex w-full items-center gap-3">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-md bg-spotify-card overflow-hidden">
                        <img
                            v-if="category.logo_url"
                            :src="category.logo_url"
                            :alt="category.name"
                            class="h-full w-full object-cover"
                        >
                        <span v-else class="text-xl icon-product text-spotify-text-gray"></span>
                    </div>

                    <div class="flex flex-col overflow-hidden">
                        <span class="truncate text-sm font-medium text-white group-hover:text-white">
                            @{{ category.name }}
                        </span>
                        <span class="text-xs text-spotify-text-gray">
                            @lang('shop::app.components.layouts.header.desktop.bottom.category')
                        </span>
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
                    categories: [],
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
                        return;
                    }

                    this.$axios.get("{{ route('shop.api.categories.tree') }}")
                        .then(response => {
                            this.categories = response.data.data;
                            localStorage.setItem('categories', JSON.stringify(this.categories));
                        })
                        .catch(error => {
                            console.log(error);
                        });
                }
            }
        });
    </script>
@endPushOnce
