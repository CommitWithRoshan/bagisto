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

<div class="bg-spotify-surface px-[60px] py-12 border-t border-white/5">
    <div class="flex flex-wrap gap-16 justify-between max-md:flex-col max-md:gap-10">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-4 min-w-[150px]">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });

                        $sectionTitle = $footerLinkSection[0]['section_title'] ?? '';
                    @endphp

                    @if ($sectionTitle)
                        <p class="font-bold text-white uppercase tracking-wider text-sm">
                            {{ $sectionTitle }}
                        </p>
                    @endif

                    <ul class="flex flex-col gap-2">
                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a
                                    href="{{ $link['url'] }}"
                                    class="text-spotify-text-gray hover:text-white hover:underline transition-all text-sm"
                                >
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        <!-- Newsletter -->
        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-col gap-4 max-w-sm">
                <p class="font-bold text-white uppercase tracking-wider text-sm">
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </p>

                <p class="text-spotify-text-gray text-sm">
                    @lang('shop::app.components.layouts.footer.subscribe-stay-touch')
                </p>

                <x-shop::form :action="route('shop.subscription.store')" class="mt-2">
                    <div class="relative">
                        <x-shop::form.control-group.control
                            type="email"
                            name="email"
                            rules="required|email"
                            class="bg-spotify-card border-white/10 text-white rounded-full px-6 py-3 w-full text-sm focus:border-spotify-green"
                            placeholder="email@example.com"
                        />
                        <button
                            type="submit"
                            class="absolute right-1 top-1 bg-white text-black font-bold px-6 py-2 rounded-full text-sm hover:scale-105 transition-transform"
                        >
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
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

        <div class="flex gap-6">
             <!-- Social Links Placeholder -->
             <span class="icon-facebook text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
             <span class="icon-twitter text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
             <span class="icon-instagram text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        </div>
    </div>
</div>
