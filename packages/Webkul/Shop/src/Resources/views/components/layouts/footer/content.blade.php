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

<footer class="mt-12 bg-spotify-surface border-t border-white/5 p-10 pb-24">
    <div class="flex justify-between gap-x-6 gap-y-8 max-1060:flex-col max-md:gap-5">
        <!-- Footer Links -->
        <div class="flex flex-wrap items-start gap-24 max-1180:gap-6">
            @if ($customization?->options)
                @foreach ($customization->options as $footerLinkSection)
                    <ul class="grid gap-4 text-sm">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white hover:underline transition-all">
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            @endif
        </div>

        <!-- News Letter subscription -->
        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="grid gap-4 max-w-[400px]">
                <p class="text-xl font-bold text-white">
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </p>

                <p class="text-sm text-spotify-text-gray">
                    @lang('shop::app.components.layouts.footer.subscribe-stay-touch')
                </p>

                <div>
                    <x-shop::form :action="route('shop.subscription.store')" class="mt-2 relative">
                        <x-shop::form.control-group.control
                            type="email"
                            class="block w-full rounded-full border-none bg-spotify-hover px-6 py-3 text-sm text-white focus:ring-1 focus:ring-white outline-none"
                            name="email"
                            rules="required|email"
                            label="Email"
                            placeholder="email@example.com"
                        />

                        <button type="submit" class="absolute top-1 right-1 bg-white text-black px-6 py-2 rounded-full font-bold text-sm hover:scale-105 transition-all">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </x-shop::form>
                </div>
            </div>
        @endif
    </div>

    <div class="mt-12 pt-8 border-t border-white/5 flex justify-between items-center max-md:flex-col max-md:gap-4">
        <p class="text-xs text-spotify-text-gray">
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>
    </div>
</footer>
