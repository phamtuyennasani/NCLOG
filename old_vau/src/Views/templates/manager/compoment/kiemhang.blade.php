<p class="p_status_bill mb-0 !mt-[3px] text-center">
    <span
        class="xxl:px-vw-[6] xxl:py-vw-[2] xxl:text-vw-[12] inline-flex px-[6px] py-[2px] text-[12px] font-medium leading-[1.125rem]"
        style="--color:#{{ \Func::getColorKiemHang($item->kiemhang_status) }}">
        {{\Func::getNameKiemHang($item->kiemhang_status)}}
    </span>
</p>