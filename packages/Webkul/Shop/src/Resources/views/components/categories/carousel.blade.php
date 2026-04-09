<v-categories-carousel
    src="{{ $src }}"
    title="{{ $title }}"
    navigation-link="{{ $navigationLink ?? '' }}"
>
    <x-shop::shimmer.categories.carousel
        :count="8"
        :navigation-link="$navigationLink ?? false"
    />
</v-categories-carousel>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-categories-carousel-template"
    >
        <div
            class="mt-10 max-lg:px-8 max-md:mt-7 max-md:!px-0 max-sm:mt-5"
            v-if="! isLoading && categories?.length"
        >
            <div class="flex justify-between items-end mb-6">
                <h2 class="text-white font-bold text-2xl hover:underline cursor-pointer">
                    Explore Categories
                </h2>
            </div>

            <div class="relative">
                <div
                    ref="swiperContainer"
                    class="scrollbar-hide flex gap-6 overflow-x-hidden scroll-smooth"
                >
                    <div
                        class="group min-w-[200px] max-w-[200px] bg-spotify-surface p-4 rounded-lg hover:bg-spotify-hover transition-all duration-300 cursor-pointer relative"
                        v-for="category in categories"
                    >
                        <a
                            :href="category.slug"
                            class="block aspect-square mb-4 overflow-hidden rounded-md shadow-lg"
                            :aria-label="category.name"
                        >
                            <x-shop::media.images.lazy
                                ::src="category.logo?.small_image_url || fallback"
                                ::srcset="`
                                    ${(category.logo?.small_image_url || fallback)} 150w,
                                    ${(category.logo?.medium_image_url || fallback)} 300w
                                `"
                                sizes="200px"
                                width="200"
                                height="200"
                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                ::alt="category.name"
                            />
                        </a>

                        <a
                            :href="category.slug"
                            class="block"
                        >
                            <p
                                class="text-white font-bold text-base truncate"
                                v-text="category.name"
                            >
                            </p>
                        </a>

                        <!-- Play Button Overlay -->
                        <div class="absolute bottom-16 right-6 translate-y-4 opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                             <div class="bg-spotify-green text-black rounded-full p-4 shadow-xl hover:scale-105 transition-transform">
                                <span class="icon-arrow-right text-2xl"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <span
                    class="icon-arrow-left-stylish absolute -left-10 top-9 flex h-[50px] w-[50px] cursor-pointer items-center justify-center rounded-full border border-black bg-white text-2xl transition hover:bg-black hover:text-white max-lg:-left-7 max-md:hidden"
                    role="button"
                    aria-label="@lang('shop::components.carousel.previous')"
                    tabindex="0"
                    @click="swipeLeft"
                >
                </span>

                <span
                    class="icon-arrow-right-stylish absolute -right-6 top-9 flex h-[50px] w-[50px] cursor-pointer items-center justify-center rounded-full border border-black bg-white text-2xl transition hover:bg-black hover:text-white max-lg:-right-7 max-md:hidden"
                    role="button"
                    aria-label="@lang('shop::components.carousel.next')"
                    tabindex="0"
                    @click="swipeRight"
                >
                </span>
            </div>
        </div>

        <!-- Category Carousel Shimmer -->
        <template v-if="isLoading">
            <x-shop::shimmer.categories.carousel
                :count="8"
                :navigation-link="$navigationLink ?? false"
            />
        </template>
    </script>

    <script type="module">
        app.component('v-categories-carousel', {
            template: '#v-categories-carousel-template',

            props: [
                'src',
                'title',
                'navigationLink',
            ],

            data() {
                return {
                    isLoading: true,

                    categories: [],

                    offset: 323,

                    fallback: "{{ bagisto_asset('images/small-product-placeholder.webp') }}"
                };
            },

            mounted() {
                this.getCategories();
            },

            methods: {
                getCategories() {
                    this.$axios.get(this.src)
                        .then(response => {
                            this.isLoading = false;

                            this.categories = response.data.data;
                        }).catch(error => {
                            console.log(error);
                        });
                },

                swipeLeft() {
                    const container = this.$refs.swiperContainer;

                    container.scrollLeft -= this.offset;
                },

                swipeRight() {
                    const container = this.$refs.swiperContainer;

                    container.scrollLeft += this.offset;
                },
            },
        });
    </script>
@endPushOnce
