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

<footer class="mt-20 pb-32 px-8">
    <div class="flex flex-wrap gap-x-24 gap-y-10 border-b border-spotify-hover pb-10">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-y-3">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });
                    @endphp

                    <p class="text-white font-bold mb-1">
                        {{ trans('shop::app.components.layouts.footer.footer-content') }}
                    </p>

                    @foreach ($footerLinkSection as $link)
                        <a
                            href="{{ $link['url'] }}"
                            class="text-spotify-text-gray hover:text-white hover:underline transition-all text-sm font-medium"
                        >
                            {{ $link['title'] }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        @endif

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-col gap-y-4 max-w-sm">
                <p class="text-white font-bold">
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </p>

                <p class="text-spotify-text-gray text-sm">
                    @lang('shop::app.components.layouts.footer.subscribe-stay-touch')
                </p>

                <x-shop::form :action="route('shop.subscription.store')">
                    <div class="flex gap-x-2">
                        <x-shop::form.control-group.control
                            type="email"
                            name="email"
                            rules="required|email"
                            class="bg-spotify-card border-none text-white text-sm rounded-full px-6 py-3 w-full focus:ring-2 focus:ring-spotify-green"
                            placeholder="email@example.com"
                        />
                        <button type="submit" class="bg-white text-black font-bold px-6 py-2 rounded-full hover:scale-105 transition-all text-sm whitespace-nowrap">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="flex justify-between items-center py-8">
        <p class="text-spotify-text-gray text-xs">
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-x-6">
            <span class="icon-facebook text-spotify-text-gray hover:text-white cursor-pointer transition-all"></span>
            <span class="icon-twitter text-spotify-text-gray hover:text-white cursor-pointer transition-all"></span>
            <span class="icon-instagram text-spotify-text-gray hover:text-white cursor-pointer transition-all"></span>
        </div>
    </div>
</footer>
