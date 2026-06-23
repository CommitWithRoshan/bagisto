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

<footer class="bg-spotify-surface pt-12 pb-24 px-8">
    <div class="max-w-[1200px] mx-auto">
        <div class="flex flex-wrap justify-between gap-8 mb-12">
            @if ($customization?->options)
                @foreach ($customization->options as $footerLinkSection)
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });

                        $sectionTitle = '';
                        if (isset($footerLinkSection[0]['title'])) {
                           // Try to find a section title if possible, or just use a generic one
                           // In Bagisto customization usually options are grouped.
                        }
                    @endphp

                    <div class="min-w-[150px]">
                        <h3 class="text-white font-bold mb-4 uppercase text-sm tracking-wider">
                           @lang('shop::app.components.layouts.footer.footer-content')
                        </h3>
                        <ul class="grid gap-3">
                            @foreach ($footerLinkSection as $link)
                                <li>
                                    <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-colors text-sm font-medium">
                                        {{ $link['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            @endif

            <!-- Social Links (Placeholder) -->
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-spotify-text-gray/20 transition-all cursor-pointer">
                    <span class="icon-heart"></span>
                </div>
                <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-spotify-text-gray/20 transition-all cursor-pointer">
                    <span class="icon-share"></span>
                </div>
            </div>
        </div>

        <div class="pt-8 border-t border-white/10 flex flex-wrap justify-between items-center gap-4">
            <div class="flex gap-4 text-xs text-spotify-text-gray">
                <p>
                    @if (core()->getConfigData('general.content.footer.copyright_content'))
                        {!! core()->getConfigData('general.content.footer.copyright_content') !!}
                    @else
                        @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
                    @endif
                </p>
            </div>
        </div>
    </div>
</footer>
