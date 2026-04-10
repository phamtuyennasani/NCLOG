<p class="xxl:text-vw-[14] mb-0 text-[14px] text-black">
    {{ !empty($item->cuocbanall['bonus_kh']) ? number_format($item->cuocbanall['bonus_kh'], 0, ',', '.') : '-' }}
</p>
<p class="xxl:text-vw-[14] mb-0 text-[14px] text-[#7C7C7C]">
    {{ !empty($item->payment['tien_hhkd']) ? number_format($item->payment['tien_hhkd'], 0, ',', '.') : '' }}
</p>
