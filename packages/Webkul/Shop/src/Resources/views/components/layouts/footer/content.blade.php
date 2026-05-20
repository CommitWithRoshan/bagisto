{!! view_render_event('bagisto.shop.layout.footer.content.before') !!}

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

<footer class="p-8 mt-12 bg-spotify-surface">
    <div class="flex flex-wrap gap-12 mb-12">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex-1 min-w-[150px]">
                    <h3 class="mb-4 text-sm font-bold text-white uppercase">
                        {{ $footerLinkSection[0]['title'] ?? 'Links' }}
                    </h3>

                    <ul class="grid gap-3 text-sm text-spotify-text-gray">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="hover:text-white hover:underline transition-colors">
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex-1 min-w-[300px]">
                <h3 class="mb-4 text-sm font-bold text-white uppercase">
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </h3>

                <p class="mb-4 text-sm text-spotify-text-gray">
                    @lang('shop::app.components.layouts.footer.subscribe-stay-touch')
                </p>

                <x-shop::form :action="route('shop.subscription.store')">
                    <div class="relative flex gap-2">
                        <x-shop::form.control-group.control
                            type="email"
                            name="email"
                            rules="required|email"
                            class="bg-spotify-card border-none text-white rounded-full px-4 py-2 w-full focus:ring-1 focus:ring-white"
                            placeholder="email@example.com"
                        />

                        <button type="submit" class="bg-white text-black px-6 py-2 rounded-full font-bold hover:scale-105 transition-transform">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="pt-8 border-t border-white/10 flex justify-between items-center text-xs text-spotify-text-gray">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-4">
            <a href="#" class="hover:text-white">Legal</a>
            <a href="#" class="hover:text-white">Privacy Center</a>
            <a href="#" class="hover:text-white">Privacy Policy</a>
            <a href="#" class="hover:text-white">Cookies</a>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.content.after') !!}
