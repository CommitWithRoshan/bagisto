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

<div class="mt-9 bg-spotify-surface p-[60px] max-1060:p-8 max-sm:px-4 max-sm:py-5 border-t border-white/10">
    <div class="flex justify-between gap-x-6 gap-y-8 max-1060:flex-col-reverse max-md:gap-5">
        <!-- For Desktop View -->
        <div
            class="flex flex-wrap items-start gap-24 max-1180:gap-6 max-1060:hidden"
            v-pre
        >
            @if ($customization?->options)
                @foreach ($customization->options as $footerLinkSection)
                    <ul class="grid gap-5 text-sm">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });

                            $sectionTitle = $footerLinkSection[0]['title'] ?? '';
                        @endphp

                        <li class="text-white font-bold mb-2">{{ $sectionTitle }}</li>

                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white hover:underline transition-colors">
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
            <div class="grid gap-2.5">
                <p class="text-white font-bold">
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </p>

                <p class="text-xs text-spotify-text-gray">
                    @lang('shop::app.components.layouts.footer.subscribe-stay-touch')
                </p>

                <div>
                    <x-shop::form
                        :action="route('shop.subscription.store')"
                        class="mt-2.5 rounded max-sm:mt-0"
                    >
                        <div class="relative w-full">
                            <x-shop::form.control-group.control
                                type="email"
                                class="block w-[420px] max-w-full rounded-full border-none bg-spotify-hover px-5 py-3 text-white placeholder-spotify-text-gray focus:ring-2 focus:ring-white outline-none"
                                name="email"
                                rules="required|email"
                                label="Email"
                                placeholder="email@example.com"
                            />
                            <button
                                type="submit"
                                class="absolute top-1 flex w-max items-center rounded-full bg-white px-6 py-2 font-bold text-black hover:scale-105 transition-transform ltr:right-1 rtl:left-1"
                            >
                                @lang('shop::app.components.layouts.footer.subscribe')
                            </button>
                        </div>
                    </x-shop::form>
                </div>
            </div>
        @endif
    </div>

    <div class="mt-12 pt-8 border-t border-white/10 flex justify-between items-center text-sm text-spotify-text-gray max-md:flex-col max-md:gap-4">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-4">
            <a href="#" class="hover:text-white">Legal</a>
            <a href="#" class="hover:text-white">Safety & Privacy Center</a>
            <a href="#" class="hover:text-white">Privacy Policy</a>
            <a href="#" class="hover:text-white">Cookies</a>
            <a href="#" class="hover:text-white">About Ads</a>
            <a href="#" class="hover:text-white">Accessibility</a>
        </div>
    </div>
</div>
