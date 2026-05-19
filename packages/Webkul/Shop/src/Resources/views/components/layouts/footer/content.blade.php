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

<div class="p-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-4">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });
                    @endphp

                    @foreach ($footerLinkSection as $link)
                        @if ($loop->first)
                            <h3 class="text-white font-bold">{{ $link['title'] }}</h3>
                        @else
                            <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-colors">
                                {{ $link['title'] }}
                            </a>
                        @endif
                    @endforeach
                </div>
            @endforeach
        @endif

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-col gap-4">
                <h3 class="text-white font-bold">@lang('shop::app.components.layouts.footer.newsletter-text')</h3>
                <p class="text-spotify-text-gray text-sm">@lang('shop::app.components.layouts.footer.subscribe-stay-touch')</p>
                <x-shop::form :action="route('shop.subscription.store')" class="mt-2">
                    <div class="relative flex flex-col gap-2">
                        <x-shop::form.control-group.control
                            type="email"
                            class="block w-full rounded-full border-none bg-spotify-hover px-5 py-3 text-white text-sm"
                            name="email"
                            rules="required|email"
                            label="Email"
                            placeholder="email@example.com"
                        />
                        <button type="submit" class="bg-white text-black rounded-full px-6 py-2 font-bold text-sm self-start hover:scale-105 transition-transform">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-spotify-text-gray text-sm">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-6">
            <span class="hover:text-white cursor-pointer transition-colors">Legal</span>
            <span class="hover:text-white cursor-pointer transition-colors">Privacy Center</span>
            <span class="hover:text-white cursor-pointer transition-colors">Privacy Policy</span>
            <span class="hover:text-white cursor-pointer transition-colors">Cookies</span>
        </div>
    </div>
</div>
