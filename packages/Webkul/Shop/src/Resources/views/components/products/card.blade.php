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
        <!-- Grid Card -->
        <div
            class="group w-full p-4 rounded-lg bg-spotify-card hover:bg-spotify-hover transition-colors duration-300 relative"
            v-if="mode != 'list'"
        >
            <div class="relative aspect-square mb-4 rounded-md overflow-hidden shadow-lg">
                {!! view_render_event('bagisto.shop.components.products.card.image.before') !!}

                <!-- Product Image -->
                <a
                    :href="'{{ route('shop.product_or_category.index', ':slug') }}'.replace(':slug', product.url_key)"
                    :aria-label="product.name + ' '"
                    class="block w-full h-full"
                >
                    <x-shop::media.images.lazy
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        ::src="product.base_image.medium_image_url"
                        ::srcset="`
                            ${product.base_image.small_image_url} 150w,
                            ${product.base_image.medium_image_url} 300w,
                        `"
                        sizes="(max-width: 768px) 150px, (max-width: 1200px) 300px, 600px"
                        ::key="product.id"
                        ::index="product.id"
                        ::alt="product.name"
                    />
                </a>

                {!! view_render_event('bagisto.shop.components.products.card.image.after') !!}

                <!-- Actions Overlay -->
                <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <!-- Top Actions (Wishlist & Compare) -->
                    <div class="absolute top-2 right-2 flex flex-col gap-2">
                        {!! view_render_event('bagisto.shop.components.products.card.wishlist_option.before') !!}
                        @if (core()->getConfigData('customer.settings.wishlist.wishlist_option'))
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded-full bg-black/60 text-white hover:bg-black/80 transition-colors"
                                @click="addToWishlist()"
                                :title="'@lang('shop::app.components.products.card.add-to-wishlist')'"
                            >
                                <span :class="product.is_wishlist ? 'icon-heart-fill text-red-500' : 'icon-heart'"></span>
                            </button>
                        @endif
                        {!! view_render_event('bagisto.shop.components.products.card.wishlist_option.after') !!}

                        {!! view_render_event('bagisto.shop.components.products.card.compare_option.before') !!}
                        @if (core()->getConfigData('catalog.products.settings.compare_option'))
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded-full bg-black/60 text-white hover:bg-black/80 transition-colors"
                                @click="addToCompare(product.id)"
                                :title="'@lang('shop::app.components.products.card.add-to-compare')'"
                            >
                                <span class="icon-compare"></span>
                            </button>
                        @endif
                        {!! view_render_event('bagisto.shop.components.products.card.compare_option.after') !!}
                    </div>

                    <!-- Play Button (Add to Cart) -->
                    <div
                        class="absolute bottom-2 right-2 translate-y-2 group-hover:translate-y-0 transition-all duration-300"
                        v-if="product.is_saleable"
                    >
                        {!! view_render_event('bagisto.shop.components.products.card.add_to_cart.before') !!}
                        <button
                            class="w-12 h-12 flex items-center justify-center rounded-full bg-spotify-green text-black shadow-xl hover:scale-105 transition-transform"
                            @click="addToCart()"
                            :disabled="isAddingToCart"
                            :title="'@lang('shop::app.components.products.card.add-to-cart')'"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <polygon points="5 3 19 12 5 21 5 3"></polygon>
                            </svg>
                        </button>
                        {!! view_render_event('bagisto.shop.components.products.card.add_to_cart.after') !!}
                    </div>
                </div>
            </div>

            <!-- Product Information Section -->
            <div class="flex flex-col gap-1 overflow-hidden">
                {!! view_render_event('bagisto.shop.components.products.card.name.before') !!}
                <a
                    :href="'{{ route('shop.product_or_category.index', ':slug') }}'.replace(':slug', product.url_key)"
                    class="text-white font-bold truncate hover:underline"
                >
                    @{{ product.name }}
                </a>
                {!! view_render_event('bagisto.shop.components.products.card.name.after') !!}

                <!-- Pricing -->
                {!! view_render_event('bagisto.shop.components.products.card.price.before') !!}
                <div
                    class="text-spotify-text-gray text-sm font-medium"
                    v-html="product.price_html"
                >
                </div>
                {!! view_render_event('bagisto.shop.components.products.card.price.after') !!}
            </div>

            <!-- Badges -->
            <div class="absolute top-6 left-6 flex flex-col gap-1 pointer-events-none">
                <span v-if="product.on_sale" class="bg-red-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-sm uppercase">@lang('shop::app.components.products.card.sale')</span>
                <span v-else-if="product.is_new" class="bg-spotify-green text-black text-[10px] font-bold px-2 py-0.5 rounded-sm uppercase">@lang('shop::app.components.products.card.new')</span>
            </div>
        </div>

        <!-- List Card (Simplified for Spotify style) -->
        <div
            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/10 group transition-colors"
            v-else
        >
            <div class="w-12 h-12 rounded overflow-hidden flex-shrink-0 relative">
                <x-shop::media.images.lazy
                    class="w-full h-full object-cover"
                    ::src="product.base_image.small_image_url"
                    ::key="product.id"
                    ::index="product.id"
                    ::alt="product.name"
                />
                <button
                    class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity"
                    @click="addToCart()"
                    v-if="product.is_saleable"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="text-white">
                        <polygon points="5 3 19 12 5 21 5 3"></polygon>
                    </svg>
                </button>
            </div>

            <div class="flex-1 flex flex-col overflow-hidden">
                <a :href="'{{ route('shop.product_or_category.index', ':slug') }}'.replace(':slug', product.url_key)" class="text-white font-medium truncate hover:underline text-sm">
                    @{{ product.name }}
                </a>
                <div class="text-spotify-text-gray text-xs" v-html="product.price_html"></div>
            </div>

            <div class="flex items-center gap-4">
                @if(core()->getConfigData('catalog.products.settings.compare_option'))
                    <button
                        class="text-spotify-text-gray hover:text-white transition-colors opacity-0 group-hover:opacity-100"
                        @click="addToCompare(product.id)"
                        title="@lang('shop::app.components.products.card.add-to-compare')"
                    >
                        <span class="icon-compare text-lg"></span>
                    </button>
                @endif

                @if (core()->getConfigData('customer.settings.wishlist.wishlist_option'))
                    <button
                        class="text-spotify-text-gray hover:text-white transition-colors"
                        @click="addToWishlist()"
                        :class="product.is_wishlist ? 'text-spotify-green' : ''"
                        title="@lang('shop::app.components.products.card.add-to-wishlist')"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" :fill="product.is_wishlist ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </button>
                @endif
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

                    if (! value) {
                        return [];
                    }

                    return JSON.parse(value);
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
