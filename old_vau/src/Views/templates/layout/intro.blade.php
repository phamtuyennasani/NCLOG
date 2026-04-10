<div id="loader-wrapper">
    <div id="wrap">
        <div id="loader" class="loader loading-text">
            <div class="loader__logo">
                <div class="logo__inner">
                    @include('component.image', [
                        'class' => 'w-100',
                        'w' => $configType->photo->{$logoPhoto['type']}->width,
                        'h' => $configType->photo->{$logoPhoto['type']}->height,
                        'z' => 1,
                        'breakpoints' => [],
                        'is_watermarks' => false,
                        'destination' => 'photo',
                        'image' => $logoPhoto['photo'] ?? '',
                        'alt' => $setting['name' . $lang] ?? '',
                    ])
                </div>
            </div>
            <ul class="list-unstyled ps-3 mb-0">
                <li>L</li>
                <li>O</li>
                <li>A</li>
                <li>D</li>
                <li>I</li>
                <li>N</li>
                <li>G</li>
            </ul>
        </div>
    </div>
</div>
