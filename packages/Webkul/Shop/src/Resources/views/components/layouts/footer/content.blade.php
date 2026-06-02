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

<div class="px-[60px] py-10 max-md:px-8 max-sm:px-4 bg-spotify-surface border-t border-white/5">
    <div class="flex justify-between flex-wrap gap-10">
        <div class="flex flex-wrap gap-20 max-md:gap-10">
            @if ($customization?->options)
                @foreach ($customization->options as $footerLinkSection)
                    <div class="flex flex-col gap-4">
                        <p class="text-white font-bold uppercase text-xs">Section</p>
                        <ul class="flex flex-col gap-2">
                            @php
                                usort($footerLinkSection, function ($a, $b) {
                                    return $a['sort_order'] - $b['sort_order'];
                                });
                            @endphp

                            @foreach ($footerLinkSection as $link)
                                <li>
                                    <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-colors text-sm">
                                        {{ $link['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="flex gap-4">
            <button class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-spotify-card transition-all">
                <span class="icon-camera text-xl"></span>
            </button>
            <button class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-spotify-card transition-all">
                <span class="icon-camera-fill text-xl"></span>
            </button>
            <button class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-spotify-card transition-all">
                <span class="icon-camera text-xl"></span>
            </button>
        </div>
    </div>

    @if (core()->getConfigData('customer.settings.newsletter.subscription'))
        <div class="mt-20 border-t border-white/5 pt-10 flex flex-col gap-4 max-w-md">
            <p class="text-white font-bold">Subscribe to our newsletter</p>
            <x-shop::form :action="route('shop.subscription.store')">
                <div class="relative flex items-center">
                    <x-shop::form.control-group.control
                        type="email"
                        name="email"
                        rules="required|email"
                        class="bg-spotify-hover border-transparent focus:border-spotify-green text-white rounded-full px-6 py-3 w-full"
                        placeholder="email@example.com"
                    />
                    <button type="submit" class="absolute right-2 bg-white text-black font-bold px-6 py-1.5 rounded-full hover:scale-105 transition-all">
                        @lang('shop::app.components.layouts.footer.subscribe')
                    </button>
                </div>
                <x-shop::form.control-group.error control-name="email" />
            </x-shop::form>
        </div>
    @endif

    <div class="mt-20 pt-8 border-t border-white/5 flex justify-between text-spotify-text-gray text-xs">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>
    </div>
</div>
