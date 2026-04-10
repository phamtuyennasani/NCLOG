@if (!empty($extHotline))
    @php $optHotline = json_decode($extHotline['options'], true); @endphp
    @component('component.hotline.' . $optHotline['hotline'], ['val' => $extHotline, 'opt' => $optHotline])
    @endcomponent
@endif

@if (!empty($extSocial) && !empty($social))

    @php $optSocial = json_decode($extSocial['options'], true); @endphp

    @foreach ($optSocial as $k => $value)
        @if (!empty($value['status']))
            @component('component.social.' . $k, ['val' => $value, 'mxh' => $social])
            @endcomponent
        @endif
    @endforeach
@endif

@if (!empty($extPopup))
    @php
        $optPopup = json_decode($extPopup['options'], true);
        $template = $optPopup['type'] == 1 ? 'popup' : $optPopup['popup'];
    @endphp
    @component('component.popup.' . $template, ['val' => $extPopup, 'opt' => $optPopup])
    @endcomponent
@endif

@if (!empty(@$giaohang?->toArray()))
    <div class="fixed bottom-[70px] left-[20px] z-[50px] flex flex-col gap-[20px]">
        @foreach ($giaohang as $v)
            <a class="btn-frame text-decoration-none !relative" href="{{ $v['link'] }}">
                <div class="pulsation"></div>
                <div class="pulsation"></div>
                <i class="p-0">
                    @include('component.image', [
                        'class' => 'w-100',
                        'w' => $configType->photo->{$v['type']}->width,
                        'h' => $configType->photo->{$v['type']}->height,
                        'z' => 2,
                        'breakpoints' => [],
                        'is_watermarks' => false,
                        'destination' => 'photo',
                        'image' => $v['photo'] ?? '',
                        'alt' => $setting['name' . $lang] ?? '',
                    ])
                </i>
            </a>
        @endforeach
    </div>
@endif
