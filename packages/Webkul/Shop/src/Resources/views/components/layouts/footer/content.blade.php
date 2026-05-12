{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<!--
    The category repository is injected directly here because there is no way
    to retrieve it from the view composer, as this is an anonymous component.
-->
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

<footer class="mt-9 bg-spotify-surface px-[60px] py-[40px] max-md:p-8 max-sm:px-4">
    <div class="flex justify-between gap-x-6 gap-y-8 max-1060:flex-col">
        <!-- For Desktop View -->
        <div class="flex flex-wrap items-start gap-24 max-1180:gap-12">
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
                                <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-all">
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            @endif
        </div>

        {!! view_render_event('bagisto.shop.layout.footer.newsletter_subscription.before') !!}

        <!-- News Letter subscription -->
        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="grid gap-4 max-w-[400px]">
                <p class="text-white text-lg font-bold">
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </p>

                <p class="text-spotify-text-gray text-sm">
                    @lang('shop::app.components.layouts.footer.subscribe-stay-touch')
                </p>

                <x-shop::form :action="route('shop.subscription.store')">
                    <div class="relative flex gap-2">
                        <x-shop::form.control-group.control
                            type="email"
                            class="block w-full rounded-full border-none bg-spotify-hover px-5 py-3 text-white placeholder-spotify-text-gray focus:ring-2 focus:ring-white"
                            name="email"
                            rules="required|email"
                            label="Email"
                            placeholder="email@example.com"
                        />
                        <button type="submit" class="bg-white text-black font-bold px-6 py-2 rounded-full hover:scale-105 transition-all">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                    <x-shop::form.control-group.error control-name="email" />
                </x-shop::form>
            </div>
        @endif

        {!! view_render_event('bagisto.shop.layout.footer.newsletter_subscription.after') !!}
    </div>

    <div class="mt-12 pt-8 border-t border-spotify-hover flex justify-between items-center text-spotify-text-gray text-xs">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-4">
            <span class="icon-facebook text-xl hover:text-white cursor-pointer"></span>
            <span class="icon-twitter text-xl hover:text-white cursor-pointer"></span>
            <span class="icon-instagram text-xl hover:text-white cursor-pointer"></span>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
