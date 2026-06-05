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

<div class="px-8 py-12 mt-auto">
    <div class="flex flex-wrap gap-x-24 gap-y-10 mb-12">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-y-4">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });
                    @endphp

                    <h4 class="text-white font-bold text-base mb-1">
                        @if(isset($footerLinkSection[0]['title']) && count($footerLinkSection) > 1)
                            {{-- Section header if applicable --}}
                        @endif
                    </h4>

                    <ul class="flex flex-col gap-y-2">
                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-all text-sm">
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-col gap-y-4 max-w-sm ml-auto">
                <h4 class="text-white font-bold text-base">
                    @lang('shop::app.components.layouts.footer.subscribe-stay-touch')
                </h4>

                <x-shop::form :action="route('shop.subscription.store')" class="mt-2 flex flex-col gap-y-3">
                    <div class="relative">
                        <x-shop::form.control-group.control
                            type="email"
                            class="block w-full rounded-full border-none bg-spotify-hover px-6 py-3 text-sm text-white placeholder-spotify-text-gray focus:ring-2 focus:ring-white outline-none"
                            name="email"
                            rules="required|email"
                            label="Email"
                            placeholder="Email address"
                        />
                        <button
                            type="submit"
                            class="absolute right-1.5 top-1.5 bg-white text-black px-4 py-1.5 rounded-full font-bold text-xs hover:scale-105 transition-all"
                        >
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                    <x-shop::form.control-group.error control-name="email" />
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="h-px bg-white/10 w-full mb-8"></div>

    <div class="flex flex-wrap items-center justify-between gap-4 text-spotify-text-gray text-xs">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex items-center gap-x-6">
            <a href="#" class="hover:text-white transition-all">Legal</a>
            <a href="#" class="hover:text-white transition-all">Privacy Center</a>
            <a href="#" class="hover:text-white transition-all">Privacy Policy</a>
            <a href="#" class="hover:text-white transition-all">Cookies</a>
            <a href="#" class="hover:text-white transition-all">About Ads</a>
            <a href="#" class="hover:text-white transition-all">Accessibility</a>
        </div>
    </div>
</div>
