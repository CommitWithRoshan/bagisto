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

<div class="p-8 mt-12 border-t border-white/5 bg-gradient-to-b from-transparent to-black/40">
    <div class="flex flex-wrap gap-16 mb-12">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-3">
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });

                        // Treat the first item as a header visually if it exists
                        $header = array_shift($footerLinkSection);
                    @endphp

                    <p class="font-bold text-white mb-1">{{ $header['title'] }}</p>

                    @foreach ($footerLinkSection as $link)
                        <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-colors text-sm">
                            {{ $link['title'] }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        @endif

        <div class="flex gap-4 ml-auto max-md:ml-0">
            <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-[#3e3e3e] cursor-pointer transition-colors">
                <span class="icon-email text-xl"></span>
            </div>
            <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-[#3e3e3e] cursor-pointer transition-colors">
                <span class="icon-facebook text-xl"></span>
            </div>
            <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white hover:bg-[#3e3e3e] cursor-pointer transition-colors">
                <span class="icon-twitter text-xl"></span>
            </div>
        </div>
    </div>

    <hr class="border-white/10 mb-8">

    <div class="flex justify-between items-center text-spotify-text-gray text-sm pb-8">
        <p>
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                &copy; {{ date('Y') }} Bagisto Spotify Edition. All rights reserved.
            @endif
        </p>

        <div class="flex gap-4">
            <span class="hover:text-white cursor-pointer">Legal</span>
            <span class="hover:text-white cursor-pointer">Privacy Center</span>
            <span class="hover:text-white cursor-pointer">Cookies</span>
        </div>
    </div>
</div>
