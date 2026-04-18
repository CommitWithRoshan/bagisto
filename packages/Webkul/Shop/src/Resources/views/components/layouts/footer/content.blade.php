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

<div class="mt-12 flex flex-col gap-y-10 border-t border-white/10 pt-10 pb-20 px-8">
    <div class="flex flex-wrap justify-between gap-10">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-y-3">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });
                    @endphp

                    @foreach ($footerLinkSection as $link)
                        <a
                            href="{{ $link['url'] }}"
                            class="text-sm text-spotify-text-gray hover:text-white transition-all"
                        >
                            {{ $link['title'] }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        @endif

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="max-w-sm">
                <p class="text-base font-bold text-white mb-4">
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </p>

                <x-shop::form :action="route('shop.subscription.store')">
                    <div class="relative">
                        <x-shop::form.control-group.control
                            type="email"
                            name="email"
                            rules="required|email"
                            class="w-full rounded-full bg-spotify-hover border-none px-6 py-3 text-sm text-white focus:ring-1 focus:ring-white"
                            placeholder="email@example.com"
                        />
                        <button class="absolute right-1 top-1 rounded-full bg-white px-6 py-2 text-sm font-bold text-black hover:scale-105 transition-transform">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="flex items-center justify-between border-t border-white/10 pt-8 text-xs text-spotify-text-gray">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-x-6">
            <span class="hover:text-white cursor-pointer transition-all">Legal</span>
            <span class="hover:text-white cursor-pointer transition-all">Safety & Privacy Center</span>
            <span class="hover:text-white cursor-pointer transition-all">Privacy Policy</span>
        </div>
    </div>
</div>
