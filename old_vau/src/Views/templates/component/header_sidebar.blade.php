<div class="logo-main xxl:w-vw-[169] w-[169px]">
    <a href="">
        @include('component.image', [
            'class' => 'w-100',
            'w' => $logoPhoto?->width ?? 10,
            'h' => $logoPhoto?->height ?? 10,
            'z' => 0,
            'is_watermarks' => false,
            'destination' => 'photo',
            'image' => $logoPhoto->photo ?? '',
            'alt' => $logoPhoto?->name ?? '',
        ])
    </a>
</div>
<button type="button" x-data @click="$store.globalFunc.toggleSidebar()"
    class="xxl:w-vw-[24] xxl:h-vw-[24] xxl:!rounded-vw-[5] xxl:p-vw-[6] bg-main-1/30 h-[24px] w-[24px] !rounded-[5px] p-[6px]"
    :class="(!$store.globalFunc.openSidebar) ? 'rotate-180' : ''">
    <img src="{{ assets('assets/images/icon/arrow_left.svg') }}" alt="Icon">
</button>
