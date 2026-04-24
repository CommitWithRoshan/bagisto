{!! view_render_event('bagisto.shop.layout.header.before') !!}

@if(core()->getCurrentChannel()->locales()->count() > 1 || core()->getCurrentChannel()->currencies()->count() > 1 )
    <div class="max-lg:hidden">
        <x-shop::layouts.header.desktop.top />
    </div>
@endif

<header class="sticky top-0 z-20 bg-spotify-surface/80 backdrop-blur-md px-6 py-4">
    <div class="flex items-center justify-between gap-x-8">
        <!-- Navigation Buttons -->
        <div class="flex items-center gap-x-2">
            <button class="w-8 h-8 rounded-full bg-black/40 flex items-center justify-center text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-left text-xl"></span>
            </button>

            <button class="w-8 h-8 rounded-full bg-black/40 flex items-center justify-center text-spotify-text-gray hover:text-white transition-all">
                <span class="icon-arrow-right text-xl"></span>
            </button>
        </div>

        <!-- Search Input -->
        <div class="flex-1 max-w-[500px] relative">
            <span class="icon-search absolute left-4 top-1/2 -translate-y-1/2 text-spotify-text-gray text-xl"></span>

            <form
                action="{{ route('shop.search.index') }}"
                method="GET"
            >
                <input
                    type="text"
                    name="query"
                    placeholder="What do you want to listen to?"
                    class="w-full bg-spotify-hover rounded-full py-3 pl-12 pr-4 text-white placeholder:text-spotify-text-gray border-2 border-transparent focus:border-white transition-all outline-none"
                >
            </form>
        </div>

        <!-- Auth & Actions -->
        <div class="flex items-center gap-x-6">
            @guest('customer')
                <div class="flex items-center gap-x-8 font-bold">
                    <a href="{{ route('shop.customer.register.index') }}" class="text-spotify-text-gray hover:text-white transition-all hover:scale-105">
                        Sign up
                    </a>

                    <a href="{{ route('shop.customer.session.index') }}" class="bg-white text-black px-8 py-3 rounded-full hover:scale-105 transition-all">
                        Log in
                    </a>
                </div>
            @endguest

            @auth('customer')
                <div class="flex items-center gap-x-4">
                    <a href="{{ route('shop.checkout.cart.index') }}" class="relative text-spotify-text-gray hover:text-white transition-all">
                        <span class="icon-cart text-2xl"></span>

                        @if ($cart = cart()->getCart())
                            <span class="absolute -top-1 -right-2 bg-spotify-green text-black text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">
                                {{ $cart->items->count() }}
                            </span>
                        @endif
                    </a>

                    <div class="w-8 h-8 rounded-full bg-spotify-card flex items-center justify-center border-4 border-black cursor-pointer hover:scale-110 transition-all">
                        <span class="icon-users text-sm text-white"></span>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</header>

{!! view_render_event('bagisto.shop.layout.header.after') !!}
