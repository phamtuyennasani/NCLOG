@php
    $v_items = $v->getPhotos('news')->where('type', $v['type'])->get();
@endphp
<div class="album_item {{ !empty($index) ? 'albumnb' . $index : '' }}" {{ !empty($delay) ? 'data-aos="zoom-in" data-aos-delay="' . $delay . '"' : '' }}>
    <a class="scale-img" data-fancybox="gallery{{ $v['id'] }}" href="{{ assets_photo('news', '', $v['photo'], '') }}" data-caption="{{ $v['name' . $lang] }}">
        @include('component.image', [
            'class' => 'w-100',
            'w' => $v->width,
            'h' => $v->height,
            'z' => 1,
            'breakpoints' => [],
            'is_watermarks' => false,
            'destination' => 'news',
            'image' => $v['photo'] ?? '',
            'alt' => $v['name' . $lang] ?? '',
        ])
    </a>
    @foreach ($v_items as $k2 => $v2)
        <a class="d-none" data-fancybox="gallery{{ $v['id'] }}" href="{{ assets_photo('news', '', $v2['photo'], '') }}" data-caption="{{ $v['name' . $lang] }}">
            @include('component.image', [
                'class' => 'w-100',
                'w' => $v2->width,
                'h' => $v2->height,
                'z' => 1,
                'breakpoints' => [],
                'is_watermarks' => false,
                'destination' => 'news',
                'image' => $v2['photo'] ?? '',
                'alt' => $v2['name' . $lang] ?? '',
            ])
        </a>
    @endforeach
</div>
