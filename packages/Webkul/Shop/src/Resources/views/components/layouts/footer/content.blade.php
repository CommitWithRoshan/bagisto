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

<div class="bg-spotify-surface px-8 py-10 mt-auto">
    <div class="flex justify-between flex-wrap gap-8">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-4">
                    @php
                        $sectionTitle = '';
                        if (isset($footerLinkSection[0]['title'])) {
                            // In some versions title is part of the first element or separate
                        }
                    @endphp
                    <p class="text-white font-bold">{{ $footerLinkSection[0]['title'] ?? trans('shop::app.components.layouts.footer.content.company') }}</p>
                    <ul class="flex flex-col gap-2">
                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-all">
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        <div class="flex gap-4">
            <a
                href="https://www.facebook.com/bagisto"
                target="_blank"
                rel="noopener"
                class="w-10 h-10 bg-spotify-hover rounded-full flex items-center justify-center hover:bg-spotify-text-gray/20 transition-all"
                aria-label="Facebook"
            >
                <span class="icon-facebook text-xl text-white"></span>
            </a>
            <a
                href="https://twitter.com/bagistocommerce"
                target="_blank"
                rel="noopener"
                class="w-10 h-10 bg-spotify-hover rounded-full flex items-center justify-center hover:bg-spotify-text-gray/20 transition-all"
                aria-label="Twitter"
            >
                <span class="icon-twitter text-xl text-white"></span>
            </a>
            <a
                href="https://www.instagram.com/bagistocommerce"
                target="_blank"
                rel="noopener"
                class="w-10 h-10 bg-spotify-hover rounded-full flex items-center justify-center hover:bg-spotify-text-gray/20 transition-all"
                aria-label="Instagram"
            >
                <span class="icon-instagram text-xl text-white"></span>
            </a>
        </div>
    </div>

    <div class="mt-10 pt-8 border-t border-white/10 flex justify-between text-spotify-text-gray text-sm">
        <div class="flex gap-4">
            <a href="#" class="hover:text-white">@lang('shop::app.components.layouts.footer.legal')</a>
            <a href="#" class="hover:text-white">@lang('shop::app.components.layouts.footer.privacy-center')</a>
            <a href="#" class="hover:text-white">@lang('shop::app.components.layouts.footer.privacy-policy')</a>
            <a href="#" class="hover:text-white">@lang('shop::app.components.layouts.footer.cookies')</a>
            <a href="#" class="hover:text-white">@lang('shop::app.components.layouts.footer.about-ads')</a>
            <a href="#" class="hover:text-white">@lang('shop::app.components.layouts.footer.accessibility')</a>
        </div>
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>
    </div>
</div>
