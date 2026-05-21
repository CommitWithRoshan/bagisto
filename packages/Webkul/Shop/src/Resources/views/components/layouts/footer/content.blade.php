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

<footer class="mt-12 bg-spotify-black border-t border-white/10 p-12 max-sm:p-6">
    <div class="grid grid-cols-4 gap-8 max-lg:grid-cols-2 max-sm:grid-cols-1">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-4">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });
                    @endphp

                    @foreach ($footerLinkSection as $link)
                        <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-colors text-sm">
                            {{ $link['title'] }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        @endif

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-col gap-4">
                <p class="text-white font-bold">@lang('shop::app.components.layouts.footer.newsletter-text')</p>
                <x-shop::form :action="route('shop.subscription.store')">
                    <div class="flex gap-2">
                        <x-shop::form.control-group.control
                            type="email"
                            name="email"
                            class="bg-spotify-hover border-none text-white text-sm rounded-full px-4 py-2 flex-1 focus:ring-1 focus:ring-white/20"
                            rules="required|email"
                            placeholder="Email address"
                        />
                        <button type="submit" class="bg-white text-black font-bold text-sm px-4 py-2 rounded-full hover:scale-105 transition-transform">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="mt-12 pt-8 border-t border-white/10 flex justify-between items-center text-spotify-text-gray text-xs">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>
        <div class="flex gap-4">
            <!-- Social links can be added here -->
        </div>
    </div>
</footer>
