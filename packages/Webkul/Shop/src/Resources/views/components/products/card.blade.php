<v-product-card
    {{ $attributes }}
    :product="product"
>
</v-product-card>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-product-card-template"
    >
        <!-- Spotify-style Grid Card -->
        <div
            class="group w-full p-4 rounded-lg bg-spotify-card hover:bg-spotify-hover transition-all duration-300 cursor-pointer relative"
            v-if="mode != 'list'"
        >
            <div class="relative aspect-square mb-4 overflow-hidden rounded-md shadow-2xl">
                {!! view_render_event('bagisto.shop.components.products.card.image.before') !!}

                <!-- Product Image -->
                <a
                    :href="'{{ route('shop.product_or_category.index', ':slug') }}'.replace(':slug', product.url_key)"
                    :aria-label="product.name + ' '"
                >
                    <img
                        class="w-full h-full object-cover transition-transform duration-500"
                        :src="product.base_image.medium_image_url"
                        :alt="product.name"
                    />
                </a>

                {!! view_render_event('bagisto.shop.components.products.card.image.after') !!}

                <!-- Spotify Play Button (Add to Cart) -->
                <div
                    class="absolute bottom-2 right-2 translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 z-10"
                    v-if="product.is_saleable"
                >
                    <button
                        class="w-12 h-12 rounded-full bg-spotify-green flex items-center justify-center text-black shadow-xl hover:scale-105 transition-all"
                        @click="addToCart()"
                        :disabled="isAddingToCart"
                    >
                        <span class="icon-cart text-xl ml-0.5" v-if="!isAddingToCart"></span>
                        <svg v-else class="animate-spin h-5 w-5 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Product Information Section -->
            <div class="flex flex-col gap-1 overflow-hidden">
                {!! view_render_event('bagisto.shop.components.products.card.name.before') !!}
                <p class="text-white font-bold truncate text-base">
                    @{{ product.name }}
                </p>
                {!! view_render_event('bagisto.shop.components.products.card.name.after') !!}

                <div class="flex items-center justify-between">
                    <div
                        class="text-gray-400 text-sm font-medium"
                        v-html="product.price_html"
                    ></div>

                    <button
                        class="text-gray-400 hover:text-white transition-all"
                        @click="addToWishlist()"
                        :class="product.is_wishlist ? 'text-spotify-green' : ''"
                    >
                        <span :class="product.is_wishlist ? 'icon-heart-fill' : 'icon-heart'"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- List Card (Keep existing for now or style later) -->
        <div
            class="relative flex max-w-max grid-cols-2 gap-4 overflow-hidden rounded max-sm:flex-wrap bg-spotify-card p-4 hover:bg-spotify-hover transition-all"
            v-else
        >
            <div class="group relative max-h-[258px] max-w-[250px] overflow-hidden rounded-md">
                <a :href="'{{ route('shop.product_or_category.index', ':slug') }}'.replace(':slug', product.url_key)">
                    <img
                        class="w-[250px] h-[250px] object-cover"
                        :src="product.base_image.medium_image_url"
                        :alt="product.name"
                    />
                </a>
            </div>

            <div class="grid content-start gap-2">
                <p class="text-white font-bold text-lg">
                    @{{ product.name }}
                </p>

                <div
                    class="text-gray-400 text-base"
                    v-html="product.price_html"
                ></div>

                <div class="flex gap-4 mt-4">
                    <button
                        class="px-6 py-2 rounded-full bg-spotify-green text-black font-bold text-sm hover:scale-105 transition-all"
                        :disabled="! product.is_saleable || isAddingToCart"
                        @click="addToCart()"
                    >
                        @lang('shop::app.components.products.card.add-to-cart')
                    </button>

                    <button
                        class="text-gray-400 hover:text-white transition-all text-2xl"
                        @click="addToWishlist()"
                    >
                        <span :class="product.is_wishlist ? 'icon-heart-fill text-spotify-green' : 'icon-heart'"></span>
                    </button>
                </div>
            </div>
        </div>
    </script>

    <script type="module">
        app.component('v-product-card', {
            template: '#v-product-card-template',

            props: ['mode', 'product'],

            data() {
                return {
                    isCustomer: '{{ auth()->guard('customer')->check() }}',

                    isAddingToCart: false,
                }
            },

            methods: {
                addToWishlist() {
                    if (this.isCustomer) {
                        this.$axios.post(`{{ route('shop.api.customers.account.wishlist.store') }}`, {
                                product_id: this.product.id
                            })
                            .then(response => {
                                this.product.is_wishlist = ! this.product.is_wishlist;

                                this.$emitter.emit('add-flash', { type: 'success', message: response.data.data.message });
                            })
                            .catch(error => {});
                        } else {
                            window.location.href = "{{ route('shop.customer.session.index')}}";
                        }
                },

                addToCompare(productId) {
                    if (this.isCustomer) {
                        this.$axios.post('{{ route("shop.api.compare.store") }}', {
                                'product_id': productId
                            })
                            .then(response => {
                                this.$emitter.emit('add-flash', { type: 'success', message: response.data.data.message });
                            })
                            .catch(error => {
                                if ([400, 422].includes(error.response.status)) {
                                    this.$emitter.emit('add-flash', { type: 'warning', message: error.response.data.data.message });
                                    return;
                                }
                                this.$emitter.emit('add-flash', { type: 'error', message: error.response.data.message});
                            });
                        return;
                    }

                    let items = this.getStorageValue() ?? [];
                    if (items.length) {
                        if (! items.includes(productId)) {
                            items.push(productId);
                            localStorage.setItem('compare_items', JSON.stringify(items));
                            this.$emitter.emit('add-flash', { type: 'success', message: "@lang('shop::app.components.products.card.add-to-compare-success')" });
                        } else {
                            this.$emitter.emit('add-flash', { type: 'warning', message: "@lang('shop::app.components.products.card.already-in-compare')" });
                        }
                    } else {
                        localStorage.setItem('compare_items', JSON.stringify([productId]));
                        this.$emitter.emit('add-flash', { type: 'success', message: "@lang('shop::app.components.products.card.add-to-compare-success')" });
                    }
                },

                getStorageValue(key) {
                    let value = localStorage.getItem('compare_items');
                    return value ? JSON.parse(value) : [];
                },

                addToCart() {
                    this.isAddingToCart = true;
                    this.$axios.post('{{ route("shop.api.checkout.cart.store") }}', {
                            'quantity': 1,
                            'product_id': this.product.id,
                        })
                        .then(response => {
                            if (response.data.message) {
                                this.$emitter.emit('update-mini-cart', response.data.data );
                                this.$emitter.emit('add-flash', { type: 'success', message: response.data.message });
                            } else {
                                this.$emitter.emit('add-flash', { type: 'warning', message: response.data.data.message });
                            }
                            this.isAddingToCart = false;
                        })
                        .catch(error => {
                            this.$emitter.emit('add-flash', { type: 'error', message: error.response.data.message });
                            if (error.response.data.redirect_uri) {
                                window.location.href = error.response.data.redirect_uri;
                            }
                            this.isAddingToCart = false;
                        });
                },
            },
        });
    </script>
@endpushOnce
