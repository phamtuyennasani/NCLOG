<p class="xxl:text-vw-[14] mb-0 text-[14px] text-black">
    {{ !empty($item->payment['loi_nhuan']) ? number_format($item->payment['loi_nhuan'], 0, ',', '.') . ' ₫' : '-' }}
</p>
<p class="xxl:text-vw-[14] mb-0 text-[14px] text-[#7C7C7C]">
    {{ !empty($item->payment['ty_suat']) ? $item->payment['ty_suat'] . '%' : '' }}
</p>
