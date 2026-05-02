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

<footer class="p-8 mt-auto border-t border-spotify-hover/10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-4">
                    <p class="text-white font-bold">Company</p>
                    <ul class="flex flex-col gap-2">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-colors text-sm">
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-col gap-4 lg:col-span-1">
                <p class="text-white font-bold">Subscribe</p>
                <p class="text-spotify-text-gray text-sm italic">
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </p>
                <x-shop::form :action="route('shop.subscription.store')">
                    <div class="relative group">
                        <x-shop::form.control-group.control
                            type="email"
                            class="block w-full rounded-full bg-spotify-hover border-none px-5 py-3 text-sm text-white placeholder-spotify-text-gray focus:ring-1 focus:ring-white"
                            name="email"
                            rules="required|email"
                            label="Email"
                            placeholder="email@example.com"
                        />
                        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 bg-white text-black px-4 py-1.5 rounded-full text-xs font-bold hover:scale-105 transition-transform">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="pt-8 border-t border-spotify-hover flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="text-spotify-text-gray text-sm">
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex items-center gap-6">
            <a href="#" class="text-spotify-text-gray hover:text-white text-sm transition-colors">Legal</a>
            <a href="#" class="text-spotify-text-gray hover:text-white text-sm transition-colors">Privacy Center</a>
            <a href="#" class="text-spotify-text-gray hover:text-white text-sm transition-colors">Privacy Policy</a>
            <a href="#" class="text-spotify-text-gray hover:text-white text-sm transition-colors">Cookies</a>
            <a href="#" class="text-spotify-text-gray hover:text-white text-sm transition-colors">About Ads</a>
        </div>
    </div>
</footer>
