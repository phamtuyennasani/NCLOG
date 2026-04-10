<div>
    <p class="xxl:text-vw-[14] text-main-1 mb-0 text-[14px]">
        @if (!empty($item->ngayxuathang))
            {{ \Carbon\Carbon::parse($item->ngayxuathang)->format('d-m-Y') }}
        @else
            -
        @endif
    </p>
</div>
