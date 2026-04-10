<div>
    <p class="xxl:text-vw-[14] text-main-3 mb-0 text-[14px] font-bold">
        <a class="!text-main-3 no-underline" href="{{ url('order.view', ['id' => $item->id]) }}"
            target="_blank">{{ $item->id_bill }}</a>
    </p>
    <p class="xxl:text-vw-[14] mb-0 text-[14px] text-[#7C7C7C]">{{ $item->ref_code }}</p>
</div>
