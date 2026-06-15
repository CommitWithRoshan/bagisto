@inject('themeCustomizationRepository', 'Webkul\Theme\Repositories\ThemeCustomizationRepository')

@php
    $customization = $themeCustomizationRepository->findOneWhere([
        'type'       => 'footer_links',
        'status'     => 1,
        'channel_id' => core()->getCurrentChannel()->id,
    ]);

    $links = $customization?->options ?? [];
@endphp

<footer class="bg-spotify-surface p-10 mt-10">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-white/10">
        @foreach ($links as $section)
            <div class="flex flex-col gap-4">
                <p class="text-white font-bold">{{ $section['title'] }}</p>
                <ul class="flex flex-col gap-2">
                    @foreach ($section['links'] as $link)
                        <li>
                            <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-all text-sm">
                                {{ $link['title'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach

        <!-- Social Links Placeholder -->
        <div class="flex gap-4 md:justify-end md:col-start-4">
            <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white cursor-pointer hover:bg-spotify-text-gray/20">
                <span class="icon-facebook text-xl"></span>
            </div>
            <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white cursor-pointer hover:bg-spotify-text-gray/20">
                <span class="icon-twitter text-xl"></span>
            </div>
            <div class="w-10 h-10 rounded-full bg-spotify-hover flex items-center justify-center text-white cursor-pointer hover:bg-spotify-text-gray/20">
                <span class="icon-instagram text-xl"></span>
            </div>
        </div>
    </div>

    <div class="pt-10 flex flex-col md:flex-row justify-between gap-4">
        <div class="flex flex-wrap gap-4 text-xs text-spotify-text-gray">
            <a href="#" class="hover:text-white">Legal</a>
            <a href="#" class="hover:text-white">Privacy Center</a>
            <a href="#" class="hover:text-white">Privacy Policy</a>
            <a href="#" class="hover:text-white">Cookies</a>
            <a href="#" class="hover:text-white">About Ads</a>
            <a href="#" class="hover:text-white">Accessibility</a>
        </div>
        <p class="text-xs text-spotify-text-gray">© {{ date('Y') }} Bagisto Spotify Theme</p>
    </div>
</footer>
