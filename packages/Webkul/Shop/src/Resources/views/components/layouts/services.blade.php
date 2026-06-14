{!! view_render_event('bagisto.shop.layout.features.before') !!}

@inject('themeCustomizationRepository', 'Webkul\Theme\Repositories\ThemeCustomizationRepository')

@php
    $channel = core()->getCurrentChannel();

    $customization = $themeCustomizationRepository->findOneWhere([
        'type'       => 'services_content',
        'status'     => 1,
        'theme_code' => $channel->theme,
        'channel_id' => $channel->id,
    ]); 
@endphp

@if ($customization)
    <div class="container mt-20 max-lg:px-8 max-md:mt-10 max-md:px-4" v-pre>
        <div class="max-md:max-y-6 flex justify-center gap-6 max-lg:flex-wrap max-md:grid max-md:grid-cols-2 max-md:gap-x-2.5 max-md:text-center">
            @foreach ($customization->options['services'] as $service)
                <div class="flex items-center gap-5 bg-spotify-card p-6 rounded-lg border border-white/5 hover:bg-spotify-hover transition-colors max-md:grid max-md:gap-2.5 max-sm:gap-1 max-sm:px-2">
                    <span
                        class="{{ $service['service_icon'] }} flex items-center justify-center w-[60px] h-[60px] bg-spotify-surface border border-white/10 rounded-full text-4xl text-spotify-green p-2.5 max-md:m-auto max-md:w-16 max-md:h-16 max-sm:w-10 max-sm:h-10 max-sm:text-2xl"
                        role="presentation"
                    >
                    </span>

                    <div class="max-lg:grid max-lg:justify-center text-left">
                        <p class="font-bold text-base text-white max-md:text-xl max-sm:text-sm">
                            {{ $service['title'] }}
                        </p>

                        <p class="mt-2 text-sm font-medium text-spotify-text-gray max-md:mt-0 max-md:text-base max-sm:text-xs">
                            {{ $service['description'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{!! view_render_event('bagisto.shop.layout.features.after') !!}
