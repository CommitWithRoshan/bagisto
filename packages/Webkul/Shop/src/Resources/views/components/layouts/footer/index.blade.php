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

<footer class="bg-spotify-surface p-8 mt-auto border-t border-white/5">
    <div class="max-w-[1200px] mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
            @if ($customization?->options)
                @foreach ($customization->options as $sectionTitle => $footerLinkSection)
                    <div class="flex flex-col gap-4">
                        <h3 class="font-bold text-white uppercase text-xs tracking-widest">
                            {{ str_replace('_', ' ', $sectionTitle) }}
                        </h3>
                        <ul class="flex flex-col gap-2">
                            @php
                                usort($footerLinkSection, function ($a, $b) {
                                    return $a['sort_order'] - $b['sort_order'];
                                });
                            @endphp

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

            <!-- Social/Legal Links Placeholder -->
            <div class="flex flex-col gap-4">
                <h3 class="font-bold text-white uppercase text-xs tracking-widest">
                    @lang('shop::app.components.layouts.footer.about-us')
                </h3>
                <div class="flex gap-4">
                    <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center hover:bg-spotify-text-gray/20 transition-colors cursor-pointer text-white">
                        <span class="icon-toast-info"></span>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center hover:bg-spotify-text-gray/20 transition-colors cursor-pointer text-white">
                        <span class="icon-camera"></span>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center hover:bg-spotify-text-gray/20 transition-colors cursor-pointer text-white">
                        <span class="icon-facebook"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex gap-4 text-xs font-medium text-spotify-text-gray">
                <a href="#" class="hover:text-white">@lang('shop::app.sidebar.legal')</a>
                <a href="#" class="hover:text-white">@lang('shop::app.sidebar.privacy-center')</a>
                <a href="#" class="hover:text-white">@lang('shop::app.sidebar.privacy-policy')</a>
                <a href="#" class="hover:text-white">@lang('shop::app.sidebar.cookies')</a>
                <a href="#" class="hover:text-white">@lang('shop::app.components.layouts.footer.about-us')</a>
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
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
