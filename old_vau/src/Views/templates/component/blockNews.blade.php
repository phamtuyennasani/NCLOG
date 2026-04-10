<div class="news-item-box">
    <div class="photo__item-box">
        <a href="{{ $v->slug }}" class="scale-img hover-img block aspect-[380/250]">
            @include('component.image', [
                'class' => 'w-100',
                'w' => 380,
                'h' => 250,
                'z' => 1,
                'is_watermarks' => false,
                'destination' => 'news',
                'image' => $v['photo'] ?? '',
                'alt' => $v->name,
            ])
        </a>
    </div>
    <div class="desc__item-box mt-[15px]">
        <h3 class="!mb-[16px]">
            <a href="{{ $v->slug }}"
                class="hover:!text-main font-Oswald line-clamp-2 text-[20px] font-medium leading-[25px] !text-[#222]">
                {{ $v->name }}
            </a>
        </h3>
        <p class="mb-[6px] line-clamp-3 text-[16px]">{{ $v->desc }}</p>
    </div>

</div>
