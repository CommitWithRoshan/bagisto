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

<div class="mt-12 px-8 pb-12">
    <div class="flex flex-wrap gap-12 border-b border-white/10 pb-12 max-md:gap-8">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex min-w-[160px] flex-col gap-3">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });
                    @endphp

                    <p class="font-bold text-white">Links</p>

                    <ul class="grid gap-2">
                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="text-sm text-spotify-text-gray transition hover:text-white hover:underline">
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="flex flex-1 flex-col gap-3 min-w-[240px]">
                <p class="font-bold text-white">Subscribe to Newsletter</p>
                <p class="text-sm text-spotify-text-gray">Stay in the loop with the latest trends and updates.</p>

                <x-shop::form :action="route('shop.subscription.store')" class="mt-2 flex max-w-md gap-2">
                    <x-shop::form.control-group.control
                        type="email"
                        name="email"
                        rules="required|email"
                        class="flex-1 rounded-full border-none bg-spotify-hover px-4 py-2 text-sm text-white focus:ring-1 focus:ring-white"
                        placeholder="Email Address"
                    />
                    <button type="submit" class="rounded-full bg-white px-6 py-2 text-sm font-bold text-black transition hover:scale-105 active:scale-95">
                        Subscribe
                    </button>
                </x-shop::form>
            </div>
        @endif
    </div>

    <div class="mt-8 flex items-center justify-between text-xs text-spotify-text-gray">
        <div class="flex gap-4">
            <a href="#" class="hover:text-white">Legal</a>
            <a href="#" class="hover:text-white">Safety & Privacy Center</a>
            <a href="#" class="hover:text-white">Privacy Policy</a>
            <a href="#" class="hover:text-white">Cookies</a>
            <a href="#" class="hover:text-white">About Ads</a>
            <a href="#" class="hover:text-white">Accessibility</a>
        </div>

        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                &copy; {{ date('Y') }} Bagisto Spotify Theme. All rights reserved.
            @endif
        </p>
    </div>
</div>
