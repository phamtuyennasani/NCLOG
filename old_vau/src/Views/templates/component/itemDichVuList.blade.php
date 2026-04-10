<div class="item-dichvu-list relative">
    <div class="image-cover-dichvu relative aspect-[400/250]">
        <span class="absolute inset-0 bg-black/20"></span>
        @include('component.image', [
            'class' => 'w-100',
            'w' => $v->width,
            'h' => $v->height,
            'z' => 1,
            'is_watermarks' => false,
            'destination' => 'news',
            'image' => $v['photo'] ?? '',
            'alt' => $v->name ?? '',
        ])
    </div>
    <div class="info-dichvu-list absolute inset-0 z-20 h-full w-full p-[50px]">
        <div class="title-dichvu-list mb-[20px] border-b border-white px-[20px] pb-[10px] text-center">
            <h3 class="mb-0">
                <a class="text-clamp-18/25 font-semibold uppercase text-white"
                    href="{{ $v->slug }}">{{ $v->name }}</a>
            </h3>
        </div>
        <p
            class="desc-item text-clamp-13/15 mb-[20px] line-clamp-2 min-h-[66px] text-justify leading-[22px] text-white md:line-clamp-3">
            {{ $v->desc }}</p>
        <p class="read-more">
            <a class="hover:!text-secondary text-clamp-13/16 flex items-center gap-x-[10px] font-semibold text-white"
                href="{{ $v->slug }}">
                Read more
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="8" viewBox="0 0 21 8"
                        fill="none">
                        <path
                            d="M20.3536 4.35355C20.5488 4.15829 20.5488 3.84171 20.3536 3.64645L17.1716 0.464466C16.9763 0.269204 16.6597 0.269204 16.4645 0.464466C16.2692 0.659728 16.2692 0.976311 16.4645 1.17157L19.2929 4L16.4645 6.82843C16.2692 7.02369 16.2692 7.34027 16.4645 7.53553C16.6597 7.7308 16.9763 7.7308 17.1716 7.53553L20.3536 4.35355ZM0 4V4.5H20V4V3.5H0V4Z"
                            fill="currentColor" />
                    </svg>
                </span>
            </a>
        </p>
    </div>
</div>
