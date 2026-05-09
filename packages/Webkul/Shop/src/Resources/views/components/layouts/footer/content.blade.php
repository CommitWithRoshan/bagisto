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

<footer class="mt-9 bg-spotify-surface p-10 max-sm:p-5">
    <div class="flex justify-between gap-10 flex-wrap max-1060:flex-col">
        <div class="flex gap-20 flex-wrap">
            @if ($customization?->options)
                @foreach ($customization->options as $footerLinkSection)
                    <ul class="grid gap-4 text-sm">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white hover:underline transition-all">
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            @endif
        </div>

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-col gap-4 max-w-sm">
                <p class="text-white font-bold text-lg">
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </p>

                <p class="text-spotify-text-gray text-sm">
                    @lang('shop::app.components.layouts.footer.subscribe-stay-touch')
                </p>

                <x-shop::form :action="route('shop.subscription.store')">
                    <div class="relative">
                        <x-shop::form.control-group.control
                            type="email"
                            class="block w-full rounded-full border-0 bg-spotify-hover px-5 py-3 text-white placeholder-spotify-text-gray focus:ring-2 focus:ring-white transition-all"
                            name="email"
                            rules="required|email"
                            label="Email"
                            placeholder="email@example.com"
                        />
                        <button type="submit" class="absolute right-1 top-1 bg-white text-black px-5 py-2 rounded-full font-bold hover:scale-105 transition-transform text-sm">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="mt-10 pt-8 border-t border-spotify-hover flex justify-between items-center text-spotify-text-gray text-xs">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
