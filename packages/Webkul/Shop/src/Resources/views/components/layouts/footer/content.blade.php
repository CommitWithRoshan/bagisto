<!--
    The customization repository is injected directly here because there is no way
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

<footer class="p-8 mt-10">
    <div class="flex flex-wrap gap-10 justify-between mb-10">
        <div class="flex gap-20">
            @if ($customization?->options)
                @foreach ($customization->options as $footerLinkSection)
                    <div class="flex flex-col gap-4">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        @foreach ($footerLinkSection as $link)
                            <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-colors text-sm">
                                {{ $link['title'] }}
                            </a>
                        @endforeach
                    </div>
                @endforeach
            @endif
        </div>

        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div class="max-w-md w-full">
                <p class="text-white font-bold mb-4">@lang('shop::app.components.layouts.footer.newsletter-text')</p>
                <form action="{{ route('shop.subscription.store') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input
                        type="email"
                        name="email"
                        placeholder="email@example.com"
                        class="bg-spotify-hover text-white px-4 py-2 rounded-full flex-1 outline-none focus:ring-1 focus:ring-spotify-green"
                        required
                    >
                    <button type="submit" class="bg-white text-black font-bold px-6 py-2 rounded-full hover:scale-105 transition-transform">
                        @lang('shop::app.components.layouts.footer.subscribe')
                    </button>
                </form>
            </div>
        @endif
    </div>

    <div class="pt-8 border-t border-white/10 flex justify-between items-center text-spotify-text-gray text-xs">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-4">
            <!-- Social Icons or other links -->
        </div>
    </div>
</footer>
