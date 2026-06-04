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

<footer class="mt-12 px-8 pb-12">
    <div class="flex justify-between gap-10 flex-wrap border-b border-spotify-hover pb-10">
        <div class="flex flex-wrap gap-16">
            @if ($customization?->options)
                @foreach ($customization->options as $footerLinkSection)
                    <div class="flex flex-col gap-4">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        <p class="text-white font-bold">@lang('shop::app.components.layouts.footer.footer-content')</p>

                        <ul class="flex flex-col gap-2">
                            @foreach ($footerLinkSection as $link)
                                <li>
                                    <a href="{{ $link['url'] }}" class="text-spotify-gray hover:text-white hover:underline transition-colors text-sm">
                                        {{ $link['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            @endif
        </div>

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-col gap-4 max-w-sm">
                <p class="text-white font-bold">@lang('shop::app.components.layouts.footer.newsletter-text')</p>
                <p class="text-spotify-gray text-sm">@lang('shop::app.components.layouts.footer.subscribe-stay-touch')</p>

                <x-shop::form :action="route('shop.subscription.store')">
                    <div class="relative flex">
                        <x-shop::form.control-group.control
                            type="email"
                            name="email"
                            class="bg-spotify-hover border-none text-white rounded-full px-6 py-3 w-full focus:ring-2 focus:ring-white/20"
                            rules="required|email"
                            placeholder="email@example.com"
                        />
                        <button type="submit" class="absolute right-1 top-1 bg-white text-black px-4 py-2 rounded-full font-bold text-sm hover:scale-105 transition-transform">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                    <x-shop::form.control-group.error control-name="email" />
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="text-spotify-gray text-xs">
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex items-center gap-4">
             <a href="#" class="text-spotify-gray hover:text-white transition-colors"><span class="icon-facebook"></span></a>
             <a href="#" class="text-spotify-gray hover:text-white transition-colors"><span class="icon-twitter"></span></a>
             <a href="#" class="text-spotify-gray hover:text-white transition-colors"><span class="icon-instagram"></span></a>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.content.after') !!}
