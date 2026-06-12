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

<div class="bg-spotify-surface p-10 mt-10">
    <div class="flex flex-wrap gap-10 justify-between">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-y-4 min-w-[150px]">
                    @php
                        $sectionTitle = array_key_first($customization->options) == $loop->index ? 'Company' : 'Communities';
                    @endphp
                    <h3 class="text-white font-bold">{{ $sectionTitle }}</h3>
                    <ul class="flex flex-col gap-y-2">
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

        <!-- News Letter subscription -->
        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-col gap-y-4 max-w-md">
                <h3 class="text-white font-bold">@lang('shop::app.components.layouts.footer.newsletter-text')</h3>
                <p class="text-spotify-text-gray text-sm">@lang('shop::app.components.layouts.footer.subscribe-stay-touch')</p>

                <x-shop::form :action="route('shop.subscription.store')">
                    <div class="relative">
                        <x-shop::form.control-group.control
                            type="email"
                            class="block w-full rounded-full border-white/10 bg-spotify-card px-5 py-3 text-white text-sm"
                            name="email"
                            rules="required|email"
                            placeholder="email@example.com"
                        />
                        <button type="submit" class="absolute right-1 top-1 bg-white text-black px-4 py-2 rounded-full text-xs font-bold hover:scale-105 transition-transform">
                            @lang('shop::app.components.layouts.footer.subscribe')
                        </button>
                    </div>
                </x-shop::form>
            </div>
        @endif
    </div>

    <hr class="border-white/10 my-10">

    <div class="flex justify-between items-center text-spotify-text-gray text-xs">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-x-4">
            <a href="#" class="hover:text-white transition-colors">Legal</a>
            <a href="#" class="hover:text-white transition-colors">Privacy Center</a>
            <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
            <a href="#" class="hover:text-white transition-colors">Cookies</a>
        </div>
    </div>
</div>
