<div class="flex items-center justify-between gap-x-[1.875rem]">
    <div class="box-view-more !space-y-[.3125rem]">
        <p class="text-[0.9rem]"><span class="text-main-1 inline-block font-semibold">Hoàn
                tất:</span>{{ !empty($item->ngaychottai) ? \Carbon\Carbon::parse($item->ngaychottai)->format('H:i A d/m/y') : 'Chưa hoàn tất' }}
        </p>
        <p class="mb-0 text-[0.9rem]"><span class="text-main-1 inline-block font-semibold">Xuất
                kho:</span>{{ !empty($item->ngayxuat) ? \Carbon\Carbon::parse($item->ngayxuat)->format('H:i A d/m/y') : 'Chưa xuất' }}
        </p>
    </div>
    <div class="box-view-more w-[8.75rem] !space-y-[.3125rem]">
        <p class="text-[0.9rem]"><span class="text-main-1 inline-block font-semibold">Tổng đơn hàng:</span></p>
        <p class="mb-0 text-[0.9rem]">{{ $item->tongdonhang }} đơn / {{ $item->tongkienhang }} kiện</p>
    </div>
    <div class="box-view-more w-[8.75rem] !space-y-[.3125rem]">
        <p class="text-[0.9rem]"><span class="text-main-1 inline-block font-semibold">Tổng cân nặng:</span></p>
        <p class="mb-0 text-[0.9rem]">{{ !empty($item->tongcannangbandau) ? $item->tongcannangbandau . ' Kg' : '-' }} /
            <span class="text-main-1">{{ !empty($item->tongcannang) ? $item->tongcannang . ' Kg' : '-' }}</span>
        </p>
    </div>
    <div class="box-view-more flex-1 !space-y-[.3125rem]">

    </div>
</div>
