<p class="xxl:text-vw-[14] mb-0 text-[14px] text-black">
    {{ !empty($item->cuocbanall['tong_cuoc_truoc_vat']) ? number_format(@$item->cuocbanall['tong_cuoc_truoc_vat'] + @$item->cuocbanall['vat_calc'], 0, ',', '.') : '-' }}
</p>
<p class="xxl:text-vw-[14] mb-0 text-[14px] text-[#7C7C7C]">
    {{ !empty($item->tongphuphicuocban) ? number_format($item->tongphuphicuocban, 0, ',', '.') : '-' }}
</p>
