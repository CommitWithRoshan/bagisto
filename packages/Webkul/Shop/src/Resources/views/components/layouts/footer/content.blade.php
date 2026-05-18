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

<div class="mt-20 px-[60px] pb-10 max-md:p-8 max-sm:p-4">
    <div class="grid grid-cols-4 gap-8 max-lg:grid-cols-2 max-sm:grid-cols-1">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-4">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });
                    @endphp

                    <h3 class="text-white font-bold">Navigation</h3>

                    <ul class="flex flex-col gap-2">
                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white hover:underline transition-all text-sm">
                                    {{ $link['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        <!-- Social Icons Placeholder -->
        <div class="flex gap-4 items-start justify-end max-lg:justify-start">
            <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-[#3e3e3e] cursor-pointer transition-all">
                <span class="icon-heart"></span>
            </div>
            <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-[#3e3e3e] cursor-pointer transition-all">
                <span class="icon-share"></span>
            </div>
            <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-[#3e3e3e] cursor-pointer transition-all">
                <span class="icon-support"></span>
            </div>
        </div>
    </div>

    <hr class="border-spotify-hover my-10">

    <div class="flex justify-between items-center max-sm:flex-col max-sm:gap-4">
        <p class="text-spotify-text-gray text-sm">
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        <div class="flex gap-6">
            <a href="#" class="text-spotify-text-gray text-xs hover:text-white">Legal</a>
            <a href="#" class="text-spotify-text-gray text-xs hover:text-white">Privacy Center</a>
            <a href="#" class="text-spotify-text-gray text-xs hover:text-white">Cookies</a>
        </div>
    </div>
</div>
