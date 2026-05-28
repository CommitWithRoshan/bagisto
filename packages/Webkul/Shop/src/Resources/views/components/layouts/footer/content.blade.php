{!! view_render_event('bagisto.shop.layout.footer.content.before') !!}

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

<footer class="mt-9 p-8 border-t border-white/10">
    <div class="flex flex-wrap justify-between gap-8 mb-8">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-4 min-w-[150px]">
                    <h3 class="text-white font-bold uppercase text-xs tracking-wider">
                        @lang('shop::app.components.layouts.footer.footer-content')
                    </h3>

                    <ul class="flex flex-col gap-2">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a
                                    href="{{ $link['url'] }}"
                                    class="text-spotify-text-gray hover:text-white transition-all text-sm"
                                >
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-col gap-4 max-w-sm">
                <h3 class="text-white font-bold uppercase text-xs tracking-wider">
                    @lang('shop::app.components.layouts.footer.subscribe-stay-touch')
                </h3>

                <p class="text-spotify-text-gray text-sm">
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </p>

                <x-shop::form :action="route('shop.subscription.store')" class="flex gap-2">
                    <x-shop::form.control-group.control
                        type="email"
                        class="bg-spotify-card border-none rounded-full px-4 py-2 text-white text-sm focus:ring-1 focus:ring-white flex-1"
                        name="email"
                        rules="required|email"
                        label="Email"
                        placeholder="email@example.com"
                    />

                    <button type="submit" class="bg-white text-black font-bold py-2 px-6 rounded-full hover:scale-105 transition-all text-sm">
                        @lang('shop::app.components.layouts.footer.subscribe')
                    </button>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="pt-8 border-t border-white/10 flex justify-between items-center text-xs text-spotify-text-gray">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.content.after') !!}
