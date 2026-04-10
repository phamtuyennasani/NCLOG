<div>
    <p class="xxl:text-vw-[14] uppercase font-medium mb-0 text-[14px]">
        {{ !empty($item->shipper->id) ? $item->shipper->fullname . ' - ' . $item->shipper->code : '-' }}</p>
</div>
