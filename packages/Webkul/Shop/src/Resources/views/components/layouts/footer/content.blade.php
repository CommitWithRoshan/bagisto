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

<footer class="p-10 bg-spotify-surface mt-auto">
    <div class="flex flex-wrap gap-16 mb-10">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-4">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });

                        // Attempt to get a section title if possible, though Bagisto might not provide it directly here
                        $sectionTitle = "Section";
                    @endphp

                    <h3 class="text-white font-bold">@lang('shop::app.components.layouts.footer.footer-content')</h3>

                    <ul class="flex flex-col gap-2">
                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white hover:underline transition-all text-sm">
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-col gap-4 max-w-sm">
                <h3 class="text-white font-bold">@lang('shop::app.components.layouts.footer.newsletter-text')</h3>
                <p class="text-spotify-text-gray text-sm">@lang('shop::app.components.layouts.footer.subscribe-stay-touch')</p>
                <x-shop::form :action="route('shop.subscription.store')" class="flex flex-col gap-2">
                    <div class="relative">
                        <input
                            type="email"
                            name="email"
                            class="bg-spotify-card border border-white/10 rounded-full px-4 py-2 w-full text-white text-sm focus:border-spotify-green outline-none"
                            placeholder="email@example.com"
                            required
                        >
                        <button type="submit" class="absolute right-1 top-1 bg-white text-black font-bold py-1 px-4 rounded-full text-sm hover:scale-105 transition-transform">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="text-spotify-text-gray text-xs">
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-4">
            <span class="text-spotify-text-gray text-xs hover:text-white cursor-pointer">Legal</span>
            <span class="text-spotify-text-gray text-xs hover:text-white cursor-pointer">Privacy Center</span>
            <span class="text-spotify-text-gray text-xs hover:text-white cursor-pointer">Privacy Policy</span>
            <span class="text-spotify-text-gray text-xs hover:text-white cursor-pointer">Cookies</span>
        </div>
    </div>
</footer>
