{!! view_render_event('bagisto.shop.layout.footer.before') !!}

@inject('themeCustomizationRepository', 'Webkul\Theme\Repositories\ThemeCustomizationRepository')

@php
    $channel = core()->getCurrentChannel();

    $customization = $themeCustomizationRepository->findOneWhere([
        'type'       => 'footer_links',
        'status'     => 1,
        'theme_code' => $channel->theme,
        'channel_id' => $channel->id,
    ]);
@endphp

<footer class="bg-spotify-black p-8 mt-12">
    <div class="max-w-[1440px] mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            <!-- Footer Links -->
            @if ($customization?->options)
                @foreach ($customization->options as $footerLinkSection)
                    <div class="grid gap-4">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        @foreach ($footerLinkSection as $link)
                            <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white hover:underline transition-all">
                                {{ $link['title'] }}
                            </a>
                        @endforeach
                    </div>
                @endforeach
            @endif

            <!-- Newsletter -->
            @if (core()->getConfigData('customer.settings.newsletter.subscription'))
                <div class="lg:col-span-1">
                    <p class="text-white font-bold mb-4">@lang('shop::app.components.layouts.footer.newsletter-text')</p>

                    <x-shop::form :action="route('shop.subscription.store')" class="relative">
                        <x-shop::form.control-group.control
                            type="email"
                            name="email"
                            rules="required|email"
                            class="w-full bg-spotify-hover border-none rounded-full px-6 py-3 text-white placeholder-spotify-text-gray focus:ring-2 focus:ring-white"
                            placeholder="email@example.com"
                        />
                        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 bg-white text-black font-bold px-4 py-1.5 rounded-full hover:scale-105 transition-all text-sm">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </x-shop::form>
                </div>
            @endif
        </div>

        <div class="border-t border-zinc-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-spotify-text-gray text-sm">
                @if (core()->getConfigData('general.content.footer.copyright_content'))
                    {!! core()->getConfigData('general.content.footer.copyright_content') !!}
                @else
                    @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
                @endif
            </p>

            <div class="flex gap-6">
                <!-- Social Icons Placeholder -->
                <a href="#" class="text-spotify-text-gray hover:text-white text-xl icon-facebook"></a>
                <a href="#" class="text-spotify-text-gray hover:text-white text-xl icon-twitter"></a>
                <a href="#" class="text-spotify-text-gray hover:text-white text-xl icon-instagram"></a>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
