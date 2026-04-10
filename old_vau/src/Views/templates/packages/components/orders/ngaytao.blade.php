<div>
    <p class="xxl:text-vw-[14] text-main-1 mb-0 text-[14px]">
        {{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}
    </p>
</div>
