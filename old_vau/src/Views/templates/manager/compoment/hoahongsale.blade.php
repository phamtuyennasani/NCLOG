<p class="xxl:text-vw-[14] mb-0 text-[14px] text-black">
    {{ !empty($item->cuocvonall['net_sale']) ? number_format(@$item->cuocvonall['net_sale'], 0, ',', '.') : '-' }}
</p>
<p class="xxl:text-vw-[14] mb-0 text-[14px] text-[#7C7C7C]">
    {{ !empty($item->cuocvonall['bonus_sale']) ? number_format($item->cuocvonall['bonus_sale'], 0, ',', '.') : '-' }}
</p>
