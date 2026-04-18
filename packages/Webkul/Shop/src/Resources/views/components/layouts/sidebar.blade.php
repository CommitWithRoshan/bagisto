<div class="flex h-full w-[280px] flex-col gap-2 bg-spotify-black p-2 max-lg:hidden">
    <!-- Navigation Box -->
    <div class="flex flex-col gap-y-4 rounded-lg bg-spotify-surface p-5">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-x-5 text-base font-bold text-spotify-text-gray transition-all hover:text-white"
        >
            <span class="icon-hamburger text-2xl"></span>
            @lang('shop::app.home.index.title')
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-x-5 text-base font-bold text-spotify-text-gray transition-all hover:text-white"
        >
            <span class="icon-search text-2xl"></span>
            @lang('shop::app.components.layouts.header.search')
        </a>
    </div>

    <!-- Library/Categories Box -->
    <div class="flex flex-1 flex-col overflow-hidden rounded-lg bg-spotify-surface">
        <div class="flex items-center justify-between px-5 py-4">
            <div class="flex items-center gap-x-3 text-spotify-text-gray transition-all hover:text-white cursor-pointer">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.top.category')</span>
            </div>

            <span class="icon-plus text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        </div>

        <div class="spotify-scroll flex-1 overflow-y-auto px-2 pb-4">
            <v-category-tree></v-category-tree>
        </div>
    </div>
</div>

@pushOnce('scripts')
    <script type="text/x-template" id="v-category-tree-template">
        <div class="flex flex-col gap-1">
            <div
                v-for="category in categories"
                :key="category.id"
                class="group flex items-center gap-x-3 rounded-md p-2 hover:bg-spotify-hover cursor-pointer"
            >
                <div class="h-12 w-12 flex-shrink-0 overflow-hidden rounded bg-spotify-card">
                    <img
                        v-if="category.logo_url"
                        :src="category.logo_url"
                        :alt="category.name"
                        class="h-full w-full object-cover"
                    >
                    <div v-else class="flex h-full w-full items-center justify-center bg-spotify-hover">
                        <span class="icon-product text-xl text-spotify-text-gray"></span>
                    </div>
                </div>

                <div class="flex flex-col overflow-hidden">
                    <a
                        :href="category.url"
                        class="truncate text-sm font-medium text-white group-hover:text-spotify-green"
                    >
                        @{{ category.name }}
                    </a>
                    <span class="text-xs text-spotify-text-gray truncate">Category</span>
                </div>
            </div>
        </div>
    </script>

    <script type="module">
        app.component('v-category-tree', {
            template: '#v-category-tree-template',

            data() {
                return {
                    categories: []
                }
            },

            mounted() {
                const storedCategories = localStorage.getItem('categories');

                if (storedCategories) {
                    this.categories = JSON.parse(storedCategories).slice(0, 10);
                }
            }
        });
    </script>
@endPushOnce
