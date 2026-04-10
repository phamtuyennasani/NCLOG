<div>
    <p class="xxl:text-vw-[14] mb-0 text-[14px] font-medium uppercase text-[#00B389]">
        {{ !empty($item->user->id) ? $item->user->fullname : '' }}</p>
    @if (!empty($item->photo1))
        <p class="xxl:text-vw-[14] mb-0 text-[14px] font-medium uppercase text-[#00B389]">
            <a href="{{ assets_photo('pickup', '', $item->photo1, '') }}" data-fancybox>
                <img src="{{ assets_photo('pickup', '30x30x1', $item->photo1, 'thumbs') }}" alt="{{ $item->user->fullname }}" width="30" height="30">
            </a>
        </p>
    @endif
</div>
