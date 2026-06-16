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

<div class="bg-spotify-surface px-8 py-12 mt-auto border-t border-white/5">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-4">
                    <p class="text-white font-bold uppercase tracking-wider text-sm">
                        {{ $sectionTitle ?? 'Company' }}
                    </p>

                    <ul class="flex flex-col gap-2">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return (int) ($a['sort_order'] ?? 0) - (int) ($b['sort_order'] ?? 0);
                            });
                        @endphp

                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a
                                    href="{{ $link['url'] }}"
                                    class="text-spotify-text-gray hover:text-white transition-all text-sm"
                                >
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        <!-- Social Links Placeholder -->
        <div class="flex flex-col gap-4">
            <p class="text-white font-bold uppercase tracking-wider text-sm">Follow us</p>
            <div class="flex gap-4">
                <a href="#" class="w-10 h-10 rounded-full bg-spotify-card flex items-center justify-center hover:bg-spotify-hover text-white transition-all">
                    <span class="icon-camera text-xl"></span>
                </a>
                <a href="#" class="w-10 h-10 rounded-full bg-spotify-card flex items-center justify-center hover:bg-spotify-hover text-white transition-all">
                    <span class="icon-email text-xl"></span>
                </a>
            </div>
        </div>
    </div>

    <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex flex-wrap gap-4 text-xs text-spotify-text-gray">
            <a href="#" class="hover:text-white transition-all">Legal</a>
            <a href="#" class="hover:text-white transition-all">Privacy Center</a>
            <a href="#" class="hover:text-white transition-all">Privacy Policy</a>
            <a href="#" class="hover:text-white transition-all">Cookies</a>
            <a href="#" class="hover:text-white transition-all">About Ads</a>
        </div>

        <p class="text-xs text-spotify-text-gray">
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>
    </div>
</div>
