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

<footer class="bg-spotify-surface py-20 px-[60px] max-md:px-8 max-sm:px-4 mt-20 border-t border-white/10">
    <div class="flex justify-between gap-x-6 gap-y-8 max-1060:flex-col">
        <div class="flex flex-wrap items-start gap-24 max-1180:gap-12">
            @if ($customization?->options)
                @foreach ($customization->options as $footerLinkSection)
                    <div class="flex flex-col gap-4 min-w-[160px]">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        <h3 class="font-bold text-white uppercase tracking-wider text-sm">
                            Navigation
                        </h3>

                        <ul class="flex flex-col gap-2">
                            @foreach ($footerLinkSection as $link)
                                <li>
                                    <a
                                        href="{{ $link['url'] }}"
                                        class="text-spotify-text-gray hover:text-white transition-colors duration-200"
                                    >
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
            <div class="flex flex-col gap-6 max-w-[420px]">
                <h3 class="font-bold text-white uppercase tracking-wider text-sm">
                    @lang('shop::app.components.layouts.footer.subscribe-newsletter')
                </h3>

                <p class="text-spotify-text-gray">
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </p>

                <x-shop::form :action="route('shop.subscription.store')">
                    <div class="relative flex flex-col gap-2">
                        <x-shop::form.control-group.control
                            type="email"
                            class="block w-full rounded-full border-none bg-spotify-hover px-6 py-4 text-white placeholder-spotify-text-gray focus:ring-2 focus:ring-white/10"
                            name="email"
                            rules="required|email"
                            label="Email"
                            placeholder="email@example.com"
                        />

                        <x-shop::form.control-group.error control-name="email" />

                        <button
                            type="submit"
                            class="absolute top-1.5 right-2 rounded-full bg-white px-8 py-2.5 font-bold text-black hover:scale-105 transition-transform"
                        >
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="mt-20 pt-8 border-t border-white/10 flex justify-between items-center max-md:flex-col max-md:gap-4">
        <p class="text-sm text-spotify-text-gray">
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-4">
            <!-- Social Icons Placeholder -->
            <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-[#333] transition-colors cursor-pointer">
                <span class="icon-facebook text-xl"></span>
            </div>
            <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-[#333] transition-colors cursor-pointer">
                <span class="icon-twitter text-xl"></span>
            </div>
            <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-[#333] transition-colors cursor-pointer">
                <span class="icon-instagram text-xl"></span>
            </div>
        </div>
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
