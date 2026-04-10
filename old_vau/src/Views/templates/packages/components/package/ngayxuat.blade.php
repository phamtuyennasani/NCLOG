<div>
    <p class="xxl:text-vw-[14] text-main-1 mb-0 text-[14px]">
        {{ !empty($item->ngayxuat) ? \Carbon\Carbon::parse($item->ngayxuat)->format('d-m-Y') : '-' }}
    </p>
</div>
