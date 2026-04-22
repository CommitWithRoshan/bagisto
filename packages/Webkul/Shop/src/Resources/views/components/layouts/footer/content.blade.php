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

<div class="px-8 py-16 bg-spotify-surface mt-auto">
    <div class="flex flex-wrap gap-16 justify-between mb-12">
        <div class="flex flex-wrap gap-16">
            @if ($customization?->options)
                @foreach ($customization->options as $footerLinkSection)
                    <div class="flex flex-col gap-3">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        @foreach ($footerLinkSection as $link)
                            @if ($loop->first)
                                <span class="text-white font-bold mb-1">{{ $link['title'] }}</span>
                            @else
                                <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white hover:underline transition-all">
                                    {{ $link['title'] }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            @endif
        </div>

        <!-- News Letter subscription -->
        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="max-w-md w-full">
                <p class="text-white font-bold mb-4">@lang('shop::app.components.layouts.footer.subscribe-stay-touch')</p>
                <x-shop::form
                    :action="route('shop.subscription.store')"
                    class="rounded"
                >
                    <div class="relative w-full">
                        <x-shop::form.control-group.control
                            type="email"
                            class="block w-full rounded-full border-none bg-spotify-hover px-5 py-4 text-white text-sm placeholder:text-spotify-text-gray focus:ring-2 focus:ring-white transition-all"
                            name="email"
                            rules="required|email"
                            label="Email"
                            :aria-label="trans('shop::app.components.layouts.footer.email')"
                            placeholder="email@example.com"
                        />

                        <x-shop::form.control-group.error control-name="email" />

                        <button
                            type="submit"
                            class="absolute top-1.5 ltr:right-2 rtl:left-2 bg-white text-black px-6 py-2.5 rounded-full font-bold hover:scale-105 transition-transform text-sm"
                        >
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="pt-8 border-t border-spotify-hover flex justify-between items-center text-spotify-text-gray text-sm">
        <div class="flex gap-4">
            <a href="#" class="hover:text-white transition-colors">Legal</a>
            <a href="#" class="hover:text-white transition-colors">Privacy Center</a>
            <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
            <a href="#" class="hover:text-white transition-colors">Cookies</a>
            <a href="#" class="hover:text-white transition-colors">About Ads</a>
            <a href="#" class="hover:text-white transition-colors">Accessibility</a>
        </div>
        <div>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </div>
    </div>
</div>
