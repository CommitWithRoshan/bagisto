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

<div class="mt-12 px-8 pb-12 border-t border-white/10 pt-12">
    <div class="flex justify-between flex-wrap gap-8 mb-12">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-3 min-w-[150px]">
                    <span class="text-white font-bold mb-2">Company</span>
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });
                    @endphp

                    @foreach ($footerLinkSection as $link)
                        <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-all text-sm">
                            {{ $link['title'] }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        @endif

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-col gap-4 max-w-[400px]">
                <span class="text-white font-bold">@lang('shop::app.components.layouts.footer.newsletter-text')</span>
                <p class="text-spotify-text-gray text-sm">@lang('shop::app.components.layouts.footer.subscribe-stay-touch')</p>

                <x-shop::form :action="route('shop.subscription.store')" class="mt-2">
                    <div class="relative flex gap-2">
                        <x-shop::form.control-group.control
                            type="email"
                            class="bg-spotify-hover border-none text-white rounded-full px-4 py-2 flex-1 text-sm focus:ring-1 focus:ring-white"
                            name="email"
                            rules="required|email"
                            label="Email"
                            placeholder="email@example.com"
                        />
                        <button type="submit" class="bg-white text-black font-bold py-2 px-6 rounded-full hover:scale-105 transition-all text-sm">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="pt-8 border-t border-white/10 flex justify-between items-center flex-wrap gap-4 text-xs text-spotify-text-gray">
        <div class="flex gap-4">
            <span class="hover:text-white cursor-pointer transition-all">Legal</span>
            <span class="hover:text-white cursor-pointer transition-all">Privacy Center</span>
            <span class="hover:text-white cursor-pointer transition-all">Privacy Policy</span>
            <span class="hover:text-white cursor-pointer transition-all">Cookies</span>
        </div>

        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>
    </div>
</div>
