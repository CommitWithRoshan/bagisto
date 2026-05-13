<div class="p-8">
    <div class="flex justify-between gap-8 max-1060:flex-col">
        <div class="flex flex-wrap gap-16">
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

            @if ($customization?->options)
                @foreach ($customization->options as $footerLinkSection)
                    <div class="flex flex-col gap-4">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        <ul class="grid gap-2">
                            @foreach ($footerLinkSection as $link)
                                <li>
                                    <a href="{{ $link['url'] }}" class="text-spotify-text-gray hover:text-white transition-all text-sm">
                                        {{ $link['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="flex gap-4">
            <a href="#" class="w-10 h-10 rounded-full bg-spotify-card flex items-center justify-center text-white hover:bg-spotify-hover transition-all">
                <span class="icon-facebook text-xl"></span>
            </a>
            <a href="#" class="w-10 h-10 rounded-full bg-spotify-card flex items-center justify-center text-white hover:bg-spotify-hover transition-all">
                <span class="icon-twitter text-xl"></span>
            </a>
            <a href="#" class="w-10 h-10 rounded-full bg-spotify-card flex items-center justify-center text-white hover:bg-spotify-hover transition-all">
                <span class="icon-instagram text-xl"></span>
            </a>
        </div>
    </div>

    <hr class="my-8 border-white/10">

    <div class="flex justify-between items-center text-spotify-text-gray text-sm">
        <p>&copy; {{ date('Y') }} Bagisto. All rights reserved.</p>
    </div>
</div>
