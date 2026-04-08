<v-products-carousel
    src="{{ $src }}"
    title="{{ $title }}"
    navigation-link="{{ $navigationLink ?? '' }}"
>
    <x-shop::shimmer.products.carousel :navigation-link="$navigationLink ?? false" />
</v-products-carousel>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-products-carousel-template"
    >
        <div
            class="mt-12 px-8"
            v-if="! isLoading && products.length"
        >
            <div class="flex justify-between items-end mb-4">
                <a :href="navigationLink" class="hover:underline">
                    <h2 class="text-white text-2xl font-bold">
                        @{{ title }}
                    </h2>
                </a>

                <a
                    :href="navigationLink"
                    class="text-gray-400 text-sm font-bold hover:underline"
                    v-if="navigationLink"
                >
                    @lang('shop::app.components.products.carousel.view-all')
                </a>
            </div>

            <div
                ref="swiperContainer"
                class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-6"
            >
                <x-shop::products.card
                    v-for="product in products.slice(0, 6)"
                />
            </div>
        </div>

        <template v-if="isLoading">
            <x-shop::shimmer.products.carousel :navigation-link="$navigationLink ?? false" />
        </template>
    </script>

    <script type="module">
        app.component('v-products-carousel', {
            template: '#v-products-carousel-template',

            props: [
                'src',
                'title',
                'navigationLink',
            ],

            data() {
                return {
                    isLoading: true,

                    products: [],
                };
            },

            mounted() {
                this.getProducts();
            },

            methods: {
                getProducts() {
                    this.$axios.get(this.src)
                        .then(response => {
                            this.isLoading = false;
                            this.products = response.data.data;
                        }).catch(error => {
                            console.log(error);
                        });
                },
            },
        });
    </script>
@endPushOnce
