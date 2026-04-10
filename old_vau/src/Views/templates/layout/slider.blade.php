@if (!empty($slider->toArray()))
    <div class="slide_wrap">
        <div class="splide slideshow">
            <div class="splide__track">
                <div class="splide__list">
                    @foreach ($slider as $v)
                        <div class="splide__slide">
                            <a class="d-block" href="{{ $v['link'] }}" target="_blank">
                                @include('component.image', [
                                    'class' => 'w-100',
                                    'w' => $v->width,
                                    'h' => $v->height,
                                    'z' => 1,
                                    'breakpoints' => [],
                                    'is_watermarks' => false,
                                    'destination' => 'photo',
                                    'image' => $v['photo'] ?? '',
                                    'alt' => $setting['name' . $lang] ?? '',
                                ])
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif
