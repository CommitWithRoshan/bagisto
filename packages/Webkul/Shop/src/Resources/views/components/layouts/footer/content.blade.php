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

<div class="flex flex-col gap-y-12">
    <div class="flex flex-wrap justify-between gap-8">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <ul class="flex flex-col gap-y-2">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });
                    @endphp

                    @foreach ($footerLinkSection as $link)
                        <li>
                            <a href="{{ $link['url'] }}" class="hover:text-white hover:underline transition-all">
                                {{ $link['title'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        @endif

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="max-w-md w-full flex flex-col gap-y-4">
                <p class="text-2xl font-bold text-white">
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </p>

                <p class="text-sm">
                    @lang('shop::app.components.layouts.footer.subscribe-stay-touch')
                </p>

                <x-shop::form :action="route('shop.subscription.store')" class="flex gap-x-2">
                    <x-shop::form.control-group class="flex-1 !mb-0">
                        <x-shop::form.control-group.control
                            type="email"
                            name="email"
                            rules="required|email"
                            class="bg-spotify-card border-spotify-hover text-white rounded-full px-4 py-2 w-full focus:border-spotify-green"
                            placeholder="email@example.com"
                        />
                    </x-shop::form.control-group>

                    <button type="submit" class="bg-white text-black font-bold py-2 px-6 rounded-full hover:scale-105 transition-all">
                        @lang('shop::app.components.layouts.footer.subscribe')
                    </button>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="pt-8 border-t border-spotify-hover flex justify-between items-center text-xs">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-x-4">
            <span class="icon-facebook text-xl cursor-pointer hover:text-white transition-all"></span>
            <span class="icon-twitter text-xl cursor-pointer hover:text-white transition-all"></span>
            <span class="icon-instagram text-xl cursor-pointer hover:text-white transition-all"></span>
        </div>
    </div>
</div>
