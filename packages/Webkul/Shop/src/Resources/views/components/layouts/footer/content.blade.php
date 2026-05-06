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

<div class="p-8 mt-12 border-t border-white/5">
    <div class="flex flex-wrap gap-12 justify-between max-md:flex-col">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-4">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });
                    @endphp

                    @foreach ($footerLinkSection as $link)
                        <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white text-sm transition-colors">
                            {{ $link['title'] }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        @endif

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-col gap-4 max-w-sm">
                <h3 class="text-white font-bold text-lg">@lang('shop::app.components.layouts.footer.newsletter-text')</h3>
                <p class="text-spotify-text-gray text-sm">@lang('shop::app.components.layouts.footer.subscribe-stay-touch')</p>

                <x-shop::form :action="route('shop.subscription.store')" class="mt-2">
                    <div class="flex gap-2">
                        <x-shop::form.control-group.control
                            type="email"
                            name="email"
                            rules="required|email"
                            class="bg-spotify-hover border-none text-white text-sm rounded-full px-4 py-2 w-full focus:ring-1 focus:ring-white"
                            placeholder="email@example.com"
                        />
                        <button type="submit" class="bg-white text-black font-bold text-sm px-6 py-2 rounded-full hover:scale-105 transition-transform shrink-0">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                    <x-shop::form.control-group.error control-name="email" class="mt-1 text-xs" />
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="mt-12 pt-8 border-t border-white/5 flex justify-between items-center max-md:flex-col max-md:gap-4">
        <p class="text-spotify-text-gray text-xs">
             @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-4 items-center">
            @if(core()->getCurrentChannel()->locales()->count() > 1)
                <x-shop::layouts.header.desktop.top />
            @endif
        </div>
    </div>
</div>
