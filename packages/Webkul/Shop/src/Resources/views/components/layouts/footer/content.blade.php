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

<div class="flex justify-between gap-10 max-md:flex-col text-left">
    <div class="grid grid-cols-3 gap-12 flex-1">
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <div class="flex flex-col gap-3">
                    <p class="font-bold text-white">Company</p>
                    <ul class="grid gap-2 text-sm text-spotify-text-gray">
                        @php
                            usort($footerLinkSection, function ($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });
                        @endphp

                        @foreach ($footerLinkSection as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="hover:text-white hover:underline">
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
        <a href="#" class="h-10 w-10 flex items-center justify-center rounded-full bg-spotify-card text-white hover:bg-spotify-hover transition-colors">
            <span class="icon-facebook text-xl"></span>
        </a>
        <a href="#" class="h-10 w-10 flex items-center justify-center rounded-full bg-spotify-card text-white hover:bg-spotify-hover transition-colors">
            <span class="icon-twitter text-xl"></span>
        </a>
        <a href="#" class="h-10 w-10 flex items-center justify-center rounded-full bg-spotify-card text-white hover:bg-spotify-hover transition-colors">
            <span class="icon-instagram text-xl"></span>
        </a>
    </div>
</div>
