<div class="detail-box">
    <div class="title-box-detail flex items-center justify-between">
        <h3>Lợi nhuận</h3>

    </div>
    <div class="body-cannang">
        <div class="table-responsive">
            <table class="w-full">
                <thead class="bg-[#F7F8FA]/[0.8]">
                    <tr>
                        <th>Cân nặng (Re-weight)</th>
                        <th>Cước vốn</th>
                        <th>PPXD</th>
                        <th>Phụ phí khác</th>
                        <th>Vat (%)</th>
                        <th>Total VAT</th>
                        <th>TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $item->re_weight }}</td>
                        <td>{{ number_format($item->cuocvonall['don_gia'], 0, ',', '.') }}</td>
                        <td>{{ number_format($item->cuocvonall['ppxd_calc'], 0, ',', '.') }}</td>
                        <td>{{ number_format($item->phuphicuocvon, 0, ',', '.') }}</td>
                        <td>{{ $item->cuocvonall['vat'] }}</td>
                        <td>{{ number_format($item->cuocvonall['tong_vat'], 0, ',', '.') }}</td>
                        <td>{{ number_format($item->cuocvonall['tong_cuoc'], 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="footer-cannang grid grid-cols-2 gap-x-[1.563rem] gap-y-[0.938rem]" x-data="">
        <div class="">
            <hr class="!my-[1.25rem]">
            <ul class="m-0 space-y-[0.938rem] p-0">
                <li class="flex items-center justify-between">
                    <p>Cân nặng ban đầu:</p>
                    <p>{{ $item->cannangg }}</p>
                </li>
                <li class="flex items-center justify-between">
                    <p>Cân nặng tính phí:</p>
                    <p>{{ $item->cannangc }}</p>
                </li>
                <li class="text-main-1 flex items-center justify-between">
                    <p>Cân nặng Re-weight (NCC):</p>
                    <p class="!text-main-1 !font-semibold">
                        {{ !empty($item->re_weight) ? $item->re_weight : 'Chưa nhập' }}</p>
                </li>
            </ul>
        </div>
        <div>
            <hr class="!my-[1.25rem]">
            <ul class="m-0 space-y-[0.938rem] p-0">
                <li class="flex items-center justify-between">
                    <p>Tổng cước vốn đầu ra (VNĐ):</p>
                    <p x-text="$store.globalFunc.format_currency({{ $item->cuocvonall['tong_cuoc_truoc_vat'] }})">
                    </p>
                </li>
                <li class="flex items-center justify-between">
                    <p>Tổng thuế (VAT):</p>
                    <p x-text="$store.globalFunc.format_currency({{ $item->cuocvonall['tong_vat'] }})">
                    </p>
                </li>
                <li class="text-main-1 flex items-center justify-between">
                    <p>Tổng chi phí lô hàng:</p>
                    <p class="!text-main-1 !font-semibold"
                        x-text="$store.globalFunc.format_currency({{ $item->cuocvonall['tong_cuoc'] }})">
                    </p>
                </li>
                @if (!empty($item->payment['loi_nhuan']))
                    <li class="flex items-center justify-between">
                        <p>Lợi nhuận tạm tính:</p>
                        <p x-text="$store.globalFunc.format_currency({{ $item->payment['loi_nhuan_tam_tinh'] }})">
                        </p>
                    </li>
                @endif
                @if (!empty($item->cuocvonall['bonus_sale']))
                    <li class="flex items-center justify-between">
                        <p>Khấu trừ (HHKD - <span
                                class="text-main-1">{{ $item->cuocvonall['phantram_bonus_sale'] }}%</span>):
                        </p>
                        <p x-text="$store.globalFunc.format_currency({{ $item->cuocvonall['bonus_sale'] }})">
                        </p>
                    </li>
                @endif
                @if (!empty($item->payment['loi_nhuan']))
                    <li class="text-main-1 flex items-center justify-between">
                        <p>Lợi nhuận gộp:</p>
                        <p class="!text-main-1 !font-semibold"
                            x-text="$store.globalFunc.format_currency({{ $item->payment['loi_nhuan'] }})">
                        </p>
                    </li>
                @endif
                @if (!empty($item->payment['ty_suat']))
                    <li class="text-main-1 flex items-center justify-between">
                        <p>Tỷ suất lợi nhuận:</p>
                        <p class="!text-main-1 !font-semibold">
                            {{ $item->payment['ty_suat'] }}%</p>
                    </li>
                @endif
            </ul>
        </div>

    </div>
</div>
