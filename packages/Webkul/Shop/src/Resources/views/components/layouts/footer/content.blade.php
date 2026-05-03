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

<footer class="mt-12 bg-transparent p-8">
    <div class="grid grid-cols-4 gap-8 max-lg:grid-cols-2 max-sm:grid-cols-1 border-b border-spotify-hover pb-10">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="grid gap-4">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });

                        $sectionTitle = "Links"; // Bagisto usually doesn't provide section titles in this format, but we can infer or use a default
                    @endphp

                    <p class="font-bold text-white">Company</p>

                    <ul class="grid gap-2">
                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="text-sm text-spotify-text-gray hover:text-white transition-colors hover:underline">
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        <!-- Social Icons / Other Info -->
        <div class="flex justify-end gap-4 max-lg:justify-start">
            <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full bg-spotify-hover text-white hover:bg-spotify-card transition-colors">
                <span class="icon-facebook text-xl"></span>
            </a>
            <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full bg-spotify-hover text-white hover:bg-spotify-card transition-colors">
                <span class="icon-twitter text-xl"></span>
            </a>
        </div>
    </div>

    <!-- Newsletter Subscription -->
    @if (core()->getConfigData('customer.settings.newsletter.subscription'))
        <div class="mt-10 max-w-[400px]">
            <p class="text-xl font-bold text-white mb-4">
                @lang('shop::app.components.layouts.footer.newsletter-text')
            </p>

            <x-shop::form :action="route('shop.subscription.store')">
                <div class="relative flex items-center gap-2">
                    <x-shop::form.control-group.control
                        type="email"
                        name="email"
                        rules="required|email"
                        class="bg-spotify-hover border-none text-white rounded-full px-6 py-3 text-sm focus:ring-1 focus:ring-white flex-1"
                        placeholder="email@example.com"
                    />
                    <button type="submit" class="bg-white text-black font-bold rounded-full px-6 py-3 text-sm hover:scale-105 transition-transform">
                        @lang('shop::app.components.layouts.footer.subscribe')
                    </button>
                </div>
            </x-shop::form>
        </div>
    @endif

    <div class="mt-10 flex flex-wrap justify-between gap-4 py-8">
        <div class="flex flex-wrap gap-x-6 gap-y-2">
            <a href="#" class="text-xs text-spotify-text-gray hover:text-white transition-colors">Legal</a>
            <a href="#" class="text-xs text-spotify-text-gray hover:text-white transition-colors">Privacy Center</a>
            <a href="#" class="text-xs text-spotify-text-gray hover:text-white transition-colors">Privacy Policy</a>
            <a href="#" class="text-xs text-spotify-text-gray hover:text-white transition-colors">Cookies</a>
            <a href="#" class="text-xs text-spotify-text-gray hover:text-white transition-colors">About Ads</a>
            <a href="#" class="text-xs text-spotify-text-gray hover:text-white transition-colors">Accessibility</a>
        </div>

        <p class="text-xs text-spotify-text-gray">
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>
    </div>
</footer>
