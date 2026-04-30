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

<div class="mt-9 p-8 border-t border-white/10">
    <div class="flex justify-between gap-x-6 gap-y-8 max-1060:flex-col max-md:gap-5 max-sm:px-4 max-sm:py-5">
        <div class="flex flex-wrap items-start gap-24 max-1180:gap-6">
            @if ($customization?->options)
                @foreach ($customization->options as $footerLinkSection)
                    <ul class="grid gap-3 text-sm">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-colors font-medium">
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            @endif
        </div>

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="grid gap-2.5 max-w-[400px]">
                <p class="text-white font-bold">Stay Updated</p>
                <p class="text-spotify-text-gray text-xs">
                    @lang('shop::app.components.layouts.footer.subscribe-stay-touch')
                </p>

                <x-shop::form :action="route('shop.subscription.store')" class="mt-2.5">
                    <div class="relative flex gap-2">
                        <x-shop::form.control-group.control
                            type="email"
                            class="block w-full rounded-full border border-white/10 bg-spotify-hover px-5 py-2 text-sm text-white placeholder-spotify-text-gray focus:border-white focus:ring-0 outline-none"
                            name="email"
                            rules="required|email"
                            label="Email"
                            placeholder="Email address"
                        />
                        <button type="submit" class="bg-white text-black px-6 py-2 rounded-full font-bold text-sm hover:scale-105 transition-transform shrink-0">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                    <x-shop::form.control-group.error control-name="email" />
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="mt-12 pt-8 border-t border-white/10 flex justify-between items-center text-spotify-text-gray text-sm">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>
        <div class="flex gap-4">
            <span class="icon-camera text-xl hover:text-white cursor-pointer transition-colors"></span>
            <span class="icon-email text-xl hover:text-white cursor-pointer transition-colors"></span>
        </div>
    </div>
</div>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
