<div>
    <p class="xxl:text-vw-[14] mb-0 text-[14px] text-black">
        {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}
        <span class="text-main-1">({{ \Carbon\Carbon::parse($item->updated_at)->format('H:i') }})</span>
    </p>
</div>
