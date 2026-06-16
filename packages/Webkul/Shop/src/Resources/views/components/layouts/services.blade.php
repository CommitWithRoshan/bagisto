{!! view_render_event('bagisto.shop.layout.features.before') !!}

<!--
    The ThemeCustomizationRepository repository is injected directly here because there is no way
    to retrieve it from the view composer, as this is an anonymous component.
-->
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

<!-- Features -->
@if ($customization)
    <div
        class="container mt-20 max-lg:px-8 max-md:mt-10 max-md:px-4 mb-20"
        v-pre
    >
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($customization->options['services'] as $service)
                <div class="flex items-center gap-5 bg-spotify-card p-6 rounded-lg border border-white/5 hover:bg-spotify-hover transition-all cursor-pointer group">
                    <span
                        class="{{ $service['service_icon'] }} flex items-center justify-center w-16 h-16 bg-spotify-surface border border-white/10 rounded-full text-3xl text-spotify-green p-2.5 group-hover:scale-110 transition-all"
                        role="presentation"
                    >
                    </span>

                    <div class="">
                        <!-- Service Title -->
                        <p class="text-white text-lg font-bold">
                            {{ $service['title'] }}
                        </p>

                        <!-- Service Description -->
                        <p class="mt-1 text-sm font-medium text-spotify-text-gray">
                            {{ $service['description'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{!! view_render_event('bagisto.shop.layout.features.after') !!}